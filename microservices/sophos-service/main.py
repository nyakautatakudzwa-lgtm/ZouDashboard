from fastapi import FastAPI
from apscheduler.schedulers.asyncio import AsyncIOScheduler
from sophos_client import fetch_and_store_sophos_data
from database import engine, Base

app = FastAPI(title="Sophos Connector Service")
scheduler = AsyncIOScheduler()

@app.on_event("startup")
async def startup_event():
    try:
        Base.metadata.create_all(bind=engine)
    except Exception as e:
        print(f"Could not connect to DB on startup: {e}")

    await fetch_and_store_sophos_data()
    
    scheduler.add_job(fetch_and_store_sophos_data, 'interval', minutes=1)
    scheduler.start()
    print("Sophos polling scheduler started.")

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "sophos-service"}
