import os
import httpx
from datetime import datetime
from database import SessionLocal, Alert

WAZUH_API_URL = os.getenv("WAZUH_API_URL", "https://wazuh.zou.ac.zw:55000")
WAZUH_USER = os.getenv("WAZUH_USER", "wazuh-api")
WAZUH_PASSWORD = os.getenv("WAZUH_PASSWORD", "secret")

async def fetch_wazuh_token():
    try:
        async with httpx.AsyncClient(verify=False) as client:
            response = await client.get(f"{WAZUH_API_URL}/security/user/authenticate", auth=(WAZUH_USER, WAZUH_PASSWORD), timeout=5.0)
            response.raise_for_status()
            return response.json()['data']['token']
    except Exception as e:
        print(f"[{datetime.now()}] Could not authenticate with Wazuh API: {e}")
        return None

async def fetch_and_store_wazuh_alerts():
    print(f"[{datetime.now()}] Fetching alerts from Wazuh API...")
    token = await fetch_wazuh_token()
    
    alerts_to_store = []
    if token:
        try:
            headers = {"Authorization": f"Bearer {token}"}
            async with httpx.AsyncClient(verify=False) as client:
                response = await client.get(f"{WAZUH_API_URL}/alerts", headers=headers, params={"limit": 10, "sort": "-timestamp"}, timeout=10.0)
                response.raise_for_status()
                data = response.json().get('data', {}).get('affected_items', [])
                
                for item in data:
                    alerts_to_store.append({
                        "alert_id": f"wazuh-{item.get('id')}",
                        "source": "wazuh",
                        "title": item.get('rule', {}).get('description', 'Unknown Alert'),
                        "description": str(item.get('full_log', 'No log available')),
                        "severity": "critical" if int(item.get('rule', {}).get('level', 0)) >= 12 else "high" if int(item.get('rule', {}).get('level', 0)) >= 8 else "medium",
                        "endpoint_name": item.get('agent', {}).get('name', 'Unknown')
                    })
        except Exception as e:
            print(f"[{datetime.now()}] Error fetching Wazuh alerts: {e}")
    else:
        print(f"[{datetime.now()}] Using MOCK Wazuh data due to missing API connection.")
        alerts_to_store = [
            {
                "alert_id": f"wazuh-{int(datetime.now().timestamp())}",
                "source": "wazuh",
                "title": "Multiple authentication failures",
                "description": "50+ failed SSH logins detected.",
                "severity": "medium",
                "endpoint_name": "10.0.5.12"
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
        print(f"[{datetime.now()}] Successfully stored {len(alerts_to_store)} alerts from Wazuh.")
    except Exception as e:
        print(f"Database error (Docker might be down?): {e}")
        db.rollback()
    finally:
        db.close()
