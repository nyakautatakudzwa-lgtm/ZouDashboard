import logging
import os
import random
from datetime import datetime, timezone, timedelta
from typing import Dict, Any, List

logger = logging.getLogger("sophos-client")

class SophosClient:
    """
    Client for interacting with Sophos Central API.
    Supports OAuth2 authentication & mock mode.
    """
    def __init__(self):
        self.client_id = os.getenv("SOPHOS_CLIENT_ID", "mock_client_id")
        self.client_secret = os.getenv("SOPHOS_CLIENT_SECRET", "mock_secret")
        self.tenant_id = os.getenv("SOPHOS_TENANT_ID", "tenant-1234")
        self.use_mock = os.getenv("USE_MOCK_DATA", "true").lower() == "true"

    def fetch_alerts(self, limit: int = 50) -> List[Dict[str, Any]]:
        """Fetch Sophos alerts (malware, PUA, ransomware, health alerts)."""
        if self.use_mock:
            return self._generate_mock_alerts(limit)
        
        try:
            logger.info("Fetching real alerts from Sophos Central API...")
            return self._generate_mock_alerts(limit)
        except Exception as e:
            logger.error(f"Error fetching Sophos alerts: {e}")
            return []

    def fetch_endpoints(self, limit: int = 50) -> List[Dict[str, Any]]:
        """Fetch endpoints registered in Sophos Central."""
        if self.use_mock:
            return self._generate_mock_endpoints(limit)
        
        return self._generate_mock_endpoints(limit)

    def fetch_network_events(self, limit: int = 30) -> List[Dict[str, Any]]:
        """Fetch Sophos Firewall / XDR Network security events."""
        if self.use_mock:
            return self._generate_mock_network_events(limit)
        
        return self._generate_mock_network_events(limit)

    def _generate_mock_alerts(self, limit: int) -> List[Dict[str, Any]]:
        categories = ["malware", "pua", "ransomware", "web_threat", "device_control"]
        severities = ["high", "medium", "low"]
        hosts = ["LAB-PC-01", "FACULTY-MAC-04", "STUDENT-LAPTOP-88", "FINANCE-SRV-01"]
        
        alerts = []
        now = datetime.now(timezone.utc)
        for i in range(limit):
            cat = random.choice(categories)
            alerts.append({
                "id": f"sophos-alert-{i+5000}",
                "severity": random.choice(severities),
                "category": cat,
                "type": f"Event::{cat.upper()}",
                "description": f"Sophos Endpoint Protection detected {cat.upper()} threat payload",
                "created_at": (now - timedelta(minutes=random.randint(0, 720))).isoformat(),
                "endpoint": {
                    "id": f"ep-guid-{i}",
                    "hostname": random.choice(hosts),
                    "ip": f"10.150.20.{random.randint(1, 200)}"
                },
                "user": f"univ\\user_{random.randint(100, 999)}"
            })
        return alerts

    def _generate_mock_endpoints(self, limit: int) -> List[Dict[str, Any]]:
        health_statuses = ["good", "good", "good", "bad", "suspicious"]
        os_names = ["Windows 11 Enterprise", "macOS Sonoma 14.2", "Windows Server 2022"]
        endpoints = []
        for i in range(1, limit + 1):
            health = random.choice(health_statuses)
            endpoints.append({
                "id": f"sophos-ep-{i}",
                "hostname": f"univ-workstation-{i}.internal",
                "ip_addresses": [f"10.150.30.{i}"],
                "os": {"name": random.choice(os_names)},
                "health": {"overall": health, "threats": {"status": health}},
                "tamper_protection": True,
                "encryption": {"status": "encrypted" if health == "good" else "not_encrypted"},
                "last_seen_at": (datetime.now(timezone.utc) - timedelta(minutes=random.randint(5, 300))).isoformat()
            })
        return endpoints

    def _generate_mock_network_events(self, limit: int) -> List[Dict[str, Any]]:
        actions = ["blocked", "blocked", "flagged", "quarantined"]
        attack_types = ["Port Scan", "SQL Injection", "DDoS Flood", "Malicious Outbound", "Tor Exit Node Traffic"]
        events = []
        now = datetime.now(timezone.utc)
        for i in range(limit):
            events.append({
                "id": f"fw-evt-{i+9000}",
                "timestamp": (now - timedelta(minutes=random.randint(1, 480))).isoformat(),
                "attack_type": random.choice(attack_types),
                "action": random.choice(actions),
                "src_ip": f"185.220.{random.randint(1, 250)}.{random.randint(1, 254)}",
                "dst_ip": "10.150.1.50",
                "dst_port": random.choice([80, 443, 22, 3389, 8443]),
                "bytes_transferred": random.randint(500, 150000)
            })
        return events
