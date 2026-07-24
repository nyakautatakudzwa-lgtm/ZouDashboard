from datetime import datetime
from typing import Dict, Any

class SophosNormalizer:
    """Normalizes Sophos raw payloads into PostgreSQL alert, endpoint, and firewall models."""

    @staticmethod
    def normalize_alert(raw_alert: Dict[str, Any]) -> Dict[str, Any]:
        sev_map = {"high": "High", "medium": "Medium", "low": "Low"}
        category = raw_alert.get("category", "").lower()
        
        if "ransomware" in category:
            event_type = "Ransomware"
        elif "malware" in category or "pua" in category:
            event_type = "Malware"
        elif "web" in category:
            event_type = "Phishing"
        else:
            event_type = "Threat Detected"

        ep = raw_alert.get("endpoint", {})

        return {
            "source_system": "Sophos",
            "external_id": raw_alert.get("id"),
            "title": raw_alert.get("description", "Sophos Threat Event"),
            "event_type": event_type,
            "severity": sev_map.get(raw_alert.get("severity", "medium"), "Medium"),
            "status": "Open",
            "source_ip": ep.get("ip", "10.150.20.1"),
            "destination_ip": "10.150.0.1",
            "affected_hostname": ep.get("hostname", "unknown-endpoint"),
            "description": raw_alert.get("description"),
            "created_at": raw_alert.get("created_at", datetime.utcnow().isoformat()),
            "raw_payload": raw_alert
        }

    @staticmethod
    def normalize_endpoint(raw_ep: Dict[str, Any]) -> Dict[str, Any]:
        health = raw_ep.get("health", {}).get("overall", "bad")
        is_good = health == "good"
        os_info = raw_ep.get("os", {})
        ips = raw_ep.get("ip_addresses", ["10.150.30.1"])

        return {
            "hostname": raw_ep.get("hostname"),
            "ip_address": ips[0] if ips else "10.150.30.1",
            "os_name": os_info.get("name", "Windows 11"),
            "os_version": "22H2",
            "agent_status": "active" if is_good else "warning",
            "is_protected": is_good,
            "av_status": "Active" if is_good else "Outdated",
            "edr_status": "Active" if is_good else "Inactive",
            "encryption_status": "Compliant" if raw_ep.get("encryption", {}).get("status") == "encrypted" else "Non-Compliant",
            "source_system": "Sophos",
            "last_seen": raw_ep.get("last_seen_at")
        }

    @staticmethod
    def normalize_network_event(raw_evt: Dict[str, Any]) -> Dict[str, Any]:
        return {
            "source_system": "Sophos Firewall",
            "external_id": raw_evt.get("id"),
            "attack_type": raw_evt.get("attack_type"),
            "action": raw_evt.get("action", "blocked"),
            "source_ip": raw_evt.get("src_ip"),
            "destination_ip": raw_evt.get("dst_ip"),
            "destination_port": raw_evt.get("dst_port"),
            "bytes": raw_evt.get("bytes_transferred"),
            "created_at": raw_evt.get("timestamp")
        }
