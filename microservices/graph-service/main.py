from fastapi import FastAPI
from apscheduler.schedulers.asyncio import AsyncIOScheduler
from graph_client import fetch_and_store_graph_data
from database import engine, Base

app = FastAPI(title="M365 Graph Connector Service")
scheduler = AsyncIOScheduler()

@app.on_event("startup")
async def startup_event():
    try:
        Base.metadata.create_all(bind=engine)
    except Exception as e:
        print(f"Could not connect to DB on startup: {e}")

    await fetch_and_store_graph_data()
    
    # Schedule to run every 5 minutes
    scheduler.add_job(fetch_and_store_graph_data, 'interval', minutes=5)
    scheduler.start()
    print("M365 Graph polling scheduler started.")

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "graph-service"}
