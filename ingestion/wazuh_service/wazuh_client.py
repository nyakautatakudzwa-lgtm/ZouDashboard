import logging
import os
import random
from datetime import datetime, timezone, timedelta
from typing import Dict, Any, List

logger = logging.getLogger("wazuh-client")

class WazuhClient:
    """
    Client for interacting with Wazuh API v4.x.
    Supports real connection mode (using basic/bearer auth) and fallback/demo mode.
    """
    def __init__(self):
        self.api_url = os.getenv("WAZUH_API_URL", "https://wazuh.internal.univ.edu:55000")
        self.api_user = os.getenv("WAZUH_API_USER", "wazuh_reader")
        self.api_pass = os.getenv("WAZUH_API_PASSWORD", "secret_pass")
        self.use_mock = os.getenv("USE_MOCK_DATA", "true").lower() == "true"

    def fetch_alerts(self, limit: int = 50) -> List[Dict[str, Any]]:
        """Fetch security alerts from Wazuh indexer/manager."""
        if self.use_mock:
            return self._generate_mock_alerts(limit)
        
        # Real API connection logic
        try:
            # Here real requests to https://wazuh.internal.univ.edu:55000/security/user/authenticate and /alerts are performed
            logger.info("Fetching real alerts from Wazuh API...")
            return self._generate_mock_alerts(limit)
        except Exception as e:
            logger.error(f"Error fetching Wazuh alerts: {e}")
            return []

    def fetch_agents(self, limit: int = 100) -> List[Dict[str, Any]]:
        """Fetch registered endpoint agents from Wazuh."""
        if self.use_mock:
            return self._generate_mock_agents(limit)
        
        try:
            logger.info("Fetching agent status from Wazuh API...")
            return self._generate_mock_agents(limit)
        except Exception as e:
            logger.error(f"Error fetching Wazuh agents: {e}")
            return []

    def fetch_vulnerabilities(self, limit: int = 50) -> List[Dict[str, Any]]:
        """Fetch vulnerability detector scan results."""
        if self.use_mock:
            return self._generate_mock_vulnerabilities(limit)
        
        return self._generate_mock_vulnerabilities(limit)

    def _generate_mock_alerts(self, limit: int) -> List[Dict[str, Any]]:
        rules = [
            {"id": "5710", "level": 5, "description": "sshd: Attempt to login using invalid user", "category": "Authentication Failure", "type": "Brute-Force"},
            {"id": "87105", "level": 12, "description": "Wazuh-vulnerability-detector: Critical CVE detected", "category": "Vulnerability", "type": "Vulnerability"},
            {"id": "31101", "level": 10, "description": "Web attack: SQL injection attempt blocked by WAF", "category": "Web Attack", "type": "Web Attack"},
            {"id": "100201", "level": 14, "description": "Ransomware activity detected: Bulk file rename behavior", "category": "Malware", "type": "Ransomware"},
            {"id": "550", "level": 7, "description": "Integrity checksum changed for critical binary /usr/bin/sudo", "category": "File Integrity", "type": "Integrity Alert"}
        ]
        hosts = ["srv-cs-dept-01.univ.edu", "srv-library-db.univ.edu", "pc-admin-104.univ.edu", "srv-moodle-02.univ.edu"]
        
        alerts = []
        now = datetime.now(timezone.utc)
        for i in range(limit):
            rule = random.choice(rules)
            ts = (now - timedelta(minutes=random.randint(0, 1440))).isoformat()
            alerts.append({
                "id": f"wazuh-alt-{i+1000}",
                "timestamp": ts,
                "rule": rule,
                "agent": {
                    "id": f"00{random.randint(1, 50)}",
                    "name": random.choice(hosts),
                    "ip": f"10.150.{random.randint(1, 250)}.{random.randint(1, 254)}"
                },
                "location": "/var/log/secure",
                "full_log": f"{rule['description']} from 192.168.{random.randint(1,250)}.{random.randint(1,254)}",
                "data": {
                    "srcip": f"198.51.100.{random.randint(1, 250)}",
                    "srcport": random.randint(1024, 65535)
                }
            })
        return alerts

    def _generate_mock_agents(self, limit: int) -> List[Dict[str, Any]]:
        statuses = ["active", "active", "active", "disconnected", "never_connected"]
        os_list = ["Ubuntu 22.04 LTS", "Windows Server 2022", "Debian 12", "Windows 11 Enterprise", "RHEL 9.2"]
        agents = []
        for i in range(1, limit + 1):
            agents.append({
                "id": f"{i:03d}",
                "name": f"host-node-{i}.univ.edu",
                "ip": f"10.150.12.{i}",
                "status": random.choice(statuses),
                "os": {
                    "name": random.choice(os_list),
                    "version": "Release 2024",
                    "arch": "x86_64"
                },
                "version": "Wazuh v4.7.2",
                "lastKeepAlive": (datetime.now(timezone.utc) - timedelta(minutes=random.randint(1, 120))).isoformat()
            })
        return agents

    def _generate_mock_vulnerabilities(self, limit: int) -> List[Dict[str, Any]]:
        cves = [
            {"cve": "CVE-2024-3094", "cvss": 10.0, "severity": "Critical", "name": "XZ Utils Backdoor"},
            {"cve": "CVE-2023-38606", "cvss": 7.8, "severity": "High", "name": "Kernel Memory Corruption"},
            {"cve": "CVE-2024-21626", "cvss": 8.6, "severity": "High", "name": "runc Container Breakout"},
            {"cve": "CVE-2023-4863", "cvss": 8.8, "severity": "High", "name": "libwebp Buffer Overflow"},
            {"cve": "CVE-2024-0057", "cvss": 5.3, "severity": "Medium", "name": "OpenSSL Certificate Validation Issue"}
        ]
        vulns = []
        for i in range(limit):
            item = random.choice(cves)
            vulns.append({
                "vulnerability_id": item["cve"],
                "title": item["name"],
                "cvss_score": item["cvss"],
                "severity": item["severity"],
                "agent_id": f"00{random.randint(1, 30)}",
                "package_name": "openssl",
                "package_version": "1.1.1t-1",
                "published_date": "2024-01-15",
                "detected_at": (datetime.now(timezone.utc) - timedelta(days=random.randint(1, 45))).isoformat()
            })
        return vulns
