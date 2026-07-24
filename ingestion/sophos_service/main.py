import logging
import asyncio
from fastapi import FastAPI, BackgroundTasks
from contextlib import asynccontextmanager

from sophos_client import SophosClient
from normalizer import SophosNormalizer

logging.basicConfig(level=logging.INFO, format="%(asctime)s [%(levelname)s] %(name)s: %(message)s")
logger = logging.getLogger("sophos-service")

sophos_client = SophosClient()
normalizer = SophosNormalizer()

scheduler_running = False

async def run_alert_ingestion():
    logger.info("Executing scheduled Sophos alerts ingestion (interval: 1 min)...")
    raw_alerts = sophos_client.fetch_alerts(limit=20)
    normalized = [normalizer.normalize_alert(a) for a in raw_alerts]
    logger.info(f"Successfully processed {len(normalized)} Sophos alerts.")
    return len(normalized)

async def run_endpoint_ingestion():
    logger.info("Executing scheduled Sophos endpoint sync (interval: 30 min)...")
    raw_endpoints = sophos_client.fetch_endpoints(limit=40)
    normalized = [normalizer.normalize_endpoint(ep) for ep in raw_endpoints]
    logger.info(f"Successfully synced {len(normalized)} Sophos endpoints.")
    return len(normalized)

async def periodic_scheduler():
    global scheduler_running
    scheduler_running = True
    logger.info("Sophos background ingestion scheduler started.")
    counter = 0
    while scheduler_running:
        try:
            await run_alert_ingestion()
            # Every 30 iterations (~30 mins) run endpoint sync
            if counter % 30 == 0:
                await run_endpoint_ingestion()
            counter += 1
        except Exception as e:
            logger.error(f"Error in Sophos periodic scheduler loop: {e}")
        await asyncio.sleep(60)

@asynccontextmanager
async def lifespan(app: FastAPI):
    task = asyncio.create_task(periodic_scheduler())
    yield
    global scheduler_running
    scheduler_running = False
    task.cancel()

app = FastAPI(
    title="Sophos Ingestion Service",
    description="Microservice for pulling Sophos Central alerts, endpoints, and firewall events",
    version="1.0.0",
    lifespan=lifespan
)

@app.get("/health")
def health_check():
    return {
        "status": "healthy",
        "service": "sophos-service",
        "mock_mode": sophos_client.use_mock,
        "scheduler": scheduler_running
    }

@app.post("/ingest/alerts")
async def trigger_alerts_ingestion(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_alert_ingestion)
    return {"message": "Sophos alerts ingestion triggered", "status": "processing"}

@app.post("/ingest/endpoints")
async def trigger_endpoints_ingestion(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_endpoint_ingestion)
    return {"message": "Sophos endpoints sync triggered", "status": "processing"}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8002)
