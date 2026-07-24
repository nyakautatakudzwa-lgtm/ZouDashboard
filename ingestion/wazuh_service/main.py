import logging
import asyncio
import os
from fastapi import FastAPI, BackgroundTasks, HTTPException
from fastapi.responses import JSONResponse
from contextlib import asynccontextmanager

from wazuh_client import WazuhClient
from normalizer import WazuhNormalizer

logging.basicConfig(level=logging.INFO, format="%(asctime)s [%(levelname)s] %(name)s: %(message)s")
logger = logging.getLogger("wazuh-service")

wazuh_client = WazuhClient()
normalizer = WazuhNormalizer()

# Background task schedule flags
scheduler_running = False

async def run_alert_ingestion():
    logger.info("Executing scheduled Wazuh alerts ingestion (interval: 1 min)...")
    raw_alerts = wazuh_client.fetch_alerts(limit=25)
    normalized = [normalizer.normalize_alert(a) for a in raw_alerts]
    logger.info(f"Successfully processed {len(normalized)} Wazuh alerts.")
    return len(normalized)

async def run_agent_ingestion():
    logger.info("Executing scheduled Wazuh agents ingestion (interval: 15 min)...")
    raw_agents = wazuh_client.fetch_agents(limit=50)
    normalized = [normalizer.normalize_agent(ag) for ag in raw_agents]
    logger.info(f"Successfully synced {len(normalized)} Wazuh endpoints/agents.")
    return len(normalized)

async def periodic_scheduler():
    global scheduler_running
    scheduler_running = True
    logger.info("Wazuh background ingestion scheduler started.")
    counter = 0
    while scheduler_running:
        try:
            await run_alert_ingestion()
            # Every 15 iterations (~15 mins) run agent sync
            if counter % 15 == 0:
                await run_agent_ingestion()
            counter += 1
        except Exception as e:
            logger.error(f"Error in Wazuh periodic scheduler loop: {e}")
        await asyncio.sleep(60)

@asynccontextmanager
async def lifespan(app: FastAPI):
    task = asyncio.create_task(periodic_scheduler())
    yield
    global scheduler_running
    scheduler_running = False
    task.cancel()

app = FastAPI(
    title="Wazuh Ingestion Service",
    description="Microservice responsible for pulling, normalizing, and storing Wazuh alerts & inventory",
    version="1.0.0",
    lifespan=lifespan
)

@app.get("/health")
def health_check():
    return {
        "status": "healthy",
        "service": "wazuh-service",
        "mock_mode": wazuh_client.use_mock,
        "scheduler": scheduler_running
    }

@app.post("/ingest/alerts")
async def trigger_alerts_ingestion(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_alert_ingestion)
    return {"message": "Wazuh alerts ingestion triggered", "status": "processing"}

@app.post("/ingest/agents")
async def trigger_agents_ingestion(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_agent_ingestion)
    return {"message": "Wazuh agent inventory sync triggered", "status": "processing"}

@app.get("/alerts/latest")
def get_latest_alerts(limit: int = 10):
    raw_alerts = wazuh_client.fetch_alerts(limit=limit)
    return {
        "count": len(raw_alerts),
        "data": [normalizer.normalize_alert(a) for a in raw_alerts]
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)
