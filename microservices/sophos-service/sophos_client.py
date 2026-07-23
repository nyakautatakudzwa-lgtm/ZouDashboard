import os
import httpx
from datetime import datetime
from database import SessionLocal, Alert, Endpoint

SOPHOS_CLIENT_ID = os.getenv("SOPHOS_CLIENT_ID", "mock_client_id")
SOPHOS_CLIENT_SECRET = os.getenv("SOPHOS_CLIENT_SECRET", "mock_client_secret")
SOPHOS_TENANT_ID = os.getenv("SOPHOS_TENANT_ID", "mock_tenant_id")
SOPHOS_AUTH_URL = "https://id.sophos.com/api/v2/oauth2/token"

async def fetch_sophos_token():
    try:
        async with httpx.AsyncClient() as client:
            data = {"grant_type": "client_credentials", "client_id": SOPHOS_CLIENT_ID, "client_secret": SOPHOS_CLIENT_SECRET, "scope": "token"}
            response = await client.post(SOPHOS_AUTH_URL, data=data, timeout=5.0)
            response.raise_for_status()
            return response.json().get('access_token'), response.json().get('apiHost')
    except Exception as e:
        print(f"[{datetime.now()}] Could not authenticate with Sophos API: {e}")
        return None, None

async def fetch_and_store_sophos_data():
    print(f"[{datetime.now()}] Fetching data from Sophos Central API...")
    token, api_host = await fetch_sophos_token()
    
    alerts_to_store = []
    if token and api_host:
        try:
            headers = {"Authorization": f"Bearer {token}", "X-Tenant-ID": SOPHOS_TENANT_ID}
            async with httpx.AsyncClient() as client:
                response = await client.get(f"{api_host}/siem/v1/alerts", headers=headers, timeout=10.0)
                response.raise_for_status()
                data = response.json().get('items', [])
                
                for item in data:
                    alerts_to_store.append({
                        "alert_id": f"sophos-{item.get('id')}",
                        "source": "sophos",
                        "title": item.get('description', 'Sophos Alert'),
                        "description": item.get('name', ''),
                        "severity": item.get('severity', 'medium'),
                        "endpoint_name": item.get('endpoint_id', 'Unknown')
                    })
        except Exception as e:
            print(f"[{datetime.now()}] Error fetching Sophos alerts: {e}")
    else:
        print(f"[{datetime.now()}] Using MOCK Sophos data due to missing API connection.")
        alerts_to_store = [
            {
                "alert_id": f"sophos-{int(datetime.now().timestamp())}",
                "source": "sophos",
                "title": "Malware Detected",
                "description": "Mal/Generic-S detected on FIN-LAP-42",
                "severity": "high",
                "endpoint_name": "FIN-LAP-42"
            }
        ]
    
    db = SessionLocal()
    try:
        for alert_data in alerts_to_store:
            existing = db.query(Alert).filter(Alert.alert_id == alert_data["alert_id"]).first()
            if not existing:
                new_alert = Alert(**alert_data)
                db.add(new_alert)
        db.commit()
        print(f"[{datetime.now()}] Successfully stored {len(alerts_to_store)} alerts from Sophos.")
    except Exception as e:
        print(f"Database error (Docker might be down?): {e}")
        db.rollback()
    finally:
        db.close()
