from fastapi import FastAPI
import os

app = FastAPI(title="graph-service")

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "graph-service"}
