import logging
import asyncio
from fastapi import FastAPI, BackgroundTasks
from contextlib import asynccontextmanager

from graph_client import GraphClient
from normalizer import GraphNormalizer

logging.basicConfig(level=logging.INFO, format="%(asctime)s [%(levelname)s] %(name)s: %(message)s")
logger = logging.getLogger("graph-service")

graph_client = GraphClient()
normalizer = GraphNormalizer()

scheduler_running = False

async def run_signin_ingestion():
    logger.info("Executing scheduled Azure AD sign-in logs ingestion (interval: 5 min)...")
    raw_logs = graph_client.fetch_signin_logs(limit=40)
    normalized = [normalizer.normalize_signin(l) for l in raw_logs]
    logger.info(f"Successfully processed {len(normalized)} Azure AD sign-in logs.")
    return len(normalized)

async def run_email_threat_ingestion():
    logger.info("Executing scheduled M365 email threat ingestion (interval: 2 min)...")
    raw_threats = graph_client.fetch_email_threats(limit=30)
    normalized = [normalizer.normalize_email_threat(t) for t in raw_threats]
    logger.info(f"Successfully processed {len(normalized)} M365 email security threats.")
    return len(normalized)

async def run_user_mfa_sync():
    logger.info("Executing scheduled user MFA & IAM sync (interval: 6 hrs)...")
    raw_users = graph_client.fetch_user_mfa_status(limit=100)
    normalized = [normalizer.normalize_user_mfa(u) for u in raw_users]
    logger.info(f"Successfully synced {len(normalized)} user MFA records.")
    return len(normalized)

async def periodic_scheduler():
    global scheduler_running
    scheduler_running = True
    logger.info("Graph background ingestion scheduler started.")
    counter = 0
    while scheduler_running:
        try:
            # Email threat sync every 2 minutes (counter % 2 == 0)
            if counter % 2 == 0:
                await run_email_threat_ingestion()
            # Sign-in log sync every 5 minutes (counter % 5 == 0)
            if counter % 5 == 0:
                await run_signin_ingestion()
            # User MFA sync every 360 minutes (counter % 360 == 0)
            if counter % 360 == 0:
                await run_user_mfa_sync()
            counter += 1
        except Exception as e:
            logger.error(f"Error in Graph periodic scheduler loop: {e}")
        await asyncio.sleep(60)

@asynccontextmanager
async def lifespan(app: FastAPI):
    task = asyncio.create_task(periodic_scheduler())
    yield
    global scheduler_running
    scheduler_running = False
    task.cancel()

app = FastAPI(
    title="MS Graph & Defender Ingestion Service",
    description="Microservice for pulling Azure AD sign-in logs, Defender email security, and User MFA attributes",
    version="1.0.0",
    lifespan=lifespan
)

@app.get("/health")
def health_check():
    return {
        "status": "healthy",
        "service": "graph-service",
        "mock_mode": graph_client.use_mock,
        "scheduler": scheduler_running
    }

@app.post("/ingest/signins")
async def trigger_signin_ingestion(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_signin_ingestion)
    return {"message": "Azure AD sign-in logs ingestion triggered", "status": "processing"}

@app.post("/ingest/email-threats")
async def trigger_email_threat_ingestion(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_email_threat_ingestion)
    return {"message": "M365 email threat sync triggered", "status": "processing"}

@app.post("/ingest/users-mfa")
async def trigger_user_mfa_sync(background_tasks: BackgroundTasks):
    background_tasks.add_task(run_user_mfa_sync)
    return {"message": "User MFA sync triggered", "status": "processing"}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8003)
