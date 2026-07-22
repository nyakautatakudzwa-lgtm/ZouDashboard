from fastapi import FastAPI
import os

app = FastAPI(title="wazuh-service")

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "wazuh-service"}
