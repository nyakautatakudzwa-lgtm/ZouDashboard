import os
import httpx
from datetime import datetime
from database import SessionLocal, Alert, SigninLog

GRAPH_TENANT_ID = os.getenv("GRAPH_TENANT_ID", "mock_tenant")
GRAPH_CLIENT_ID = os.getenv("GRAPH_CLIENT_ID", "mock_client")
GRAPH_CLIENT_SECRET = os.getenv("GRAPH_CLIENT_SECRET", "mock_secret")

async def fetch_graph_token():
    auth_url = f"https://login.microsoftonline.com/{GRAPH_TENANT_ID}/oauth2/v2.0/token"
    try:
        async with httpx.AsyncClient() as client:
            data = {"grant_type": "client_credentials", "client_id": GRAPH_CLIENT_ID, "client_secret": GRAPH_CLIENT_SECRET, "scope": "https://graph.microsoft.com/.default"}
            response = await client.post(auth_url, data=data, timeout=5.0)
            response.raise_for_status()
            return response.json().get('access_token')
    except Exception as e:
        print(f"[{datetime.now()}] Could not authenticate with Microsoft Graph API: {e}")
        return None

async def fetch_and_store_graph_data():
    print(f"[{datetime.now()}] Fetching data from M365 Graph API...")
    token = await fetch_graph_token()
    
    alerts_to_store = []
    if token:
        try:
            headers = {"Authorization": f"Bearer {token}"}
            async with httpx.AsyncClient() as client:
                response = await client.get("https://graph.microsoft.com/v1.0/security/alerts_v2", headers=headers, timeout=10.0)
                response.raise_for_status()
                data = response.json().get('value', [])
                
                for item in data:
                    alerts_to_store.append({
                        "alert_id": f"m365-{item.get('id')}",
                        "source": "m365",
                        "title": item.get('title', 'M365 Alert'),
                        "description": item.get('description', ''),
                        "severity": item.get('severity', 'medium'),
                        "endpoint_name": None
                    })
        except Exception as e:
            print(f"[{datetime.now()}] Error fetching M365 alerts: {e}")
    else:
        print(f"[{datetime.now()}] Using MOCK M365 data due to missing API connection.")
        alerts_to_store = [
            {
                "alert_id": f"m365-{int(datetime.now().timestamp())}",
                "source": "m365",
                "title": "Impossible Travel Detected",
                "description": "User logged in from Harare and Moscow within 2 hours.",
                "severity": "high",
                "endpoint_name": None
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
        print(f"[{datetime.now()}] Successfully stored {len(alerts_to_store)} alerts from M365.")
    except Exception as e:
        print(f"Database error (Docker might be down?): {e}")
        db.rollback()
    finally:
        db.close()
