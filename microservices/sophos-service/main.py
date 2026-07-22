from fastapi import FastAPI
import os

app = FastAPI(title="sophos-service")

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "sophos-service"}
