from fastapi import FastAPI
from apscheduler.schedulers.asyncio import AsyncIOScheduler
from wazuh_client import fetch_and_store_wazuh_alerts
from database import engine, Base

app = FastAPI(title="Wazuh Connector Service")
scheduler = AsyncIOScheduler()

@app.on_event("startup")
async def startup_event():
    # Attempt to create tables if they don't exist (fails gracefully if DB is down)
    try:
        Base.metadata.create_all(bind=engine)
    except Exception as e:
        print(f"Could not connect to DB on startup: {e}")

    # Fetch once on startup
    await fetch_and_store_wazuh_alerts()
    
    # Schedule to run every 1 minute
    scheduler.add_job(fetch_and_store_wazuh_alerts, 'interval', minutes=1)
    scheduler.start()
    print("Wazuh polling scheduler started.")

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "wazuh-service"}
