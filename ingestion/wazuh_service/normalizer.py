from datetime import datetime, timezone
from typing import Dict, Any

class WazuhNormalizer:
    """Normalizes raw Wazuh payloads into unified database schema models."""
    
    @staticmethod
    def normalize_alert(raw_alert: Dict[str, Any]) -> Dict[str, Any]:
        rule = raw_alert.get("rule", {})
        agent = raw_alert.get("agent", {})
        data = raw_alert.get("data", {})
        
        level = rule.get("level", 0)
        if level >= 12:
            severity = "Critical"
        elif level >= 8:
            severity = "High"
        elif level >= 5:
            severity = "Medium"
        else:
            severity = "Low"
            
        rule_type = rule.get("type", "Security Event")
        if "Brute-Force" in rule_type or "sshd" in rule.get("description", ""):
            event_type = "Brute-Force"
        elif "Ransomware" in rule_type or "Ransomware" in rule.get("description", ""):
            event_type = "Ransomware"
        elif "Malware" in rule_type:
            event_type = "Malware"
        elif "Phishing" in rule_type:
            event_type = "Phishing"
        else:
            event_type = "Unauthorized Access"

        return {
            "source_system": "Wazuh",
            "external_id": raw_alert.get("id"),
            "title": rule.get("description", "Wazuh Alert"),
            "event_type": event_type,
            "severity": severity,
            "status": "Open",
            "source_ip": data.get("srcip", "10.150.0.1"),
            "destination_ip": agent.get("ip", "10.150.0.100"),
            "affected_hostname": agent.get("name", "unknown-host"),
            "description": raw_alert.get("full_log", rule.get("description", "")),
            "created_at": raw_alert.get("timestamp", datetime.now(timezone.utc).isoformat()),
            "raw_payload": raw_alert
        }

    @staticmethod
    def normalize_agent(raw_agent: Dict[str, Any]) -> Dict[str, Any]:
        os_info = raw_agent.get("os", {})
        status = raw_agent.get("status", "disconnected")
        
        return {
            "hostname": raw_agent.get("name"),
            "ip_address": raw_agent.get("ip"),
            "os_name": os_info.get("name", "Unknown OS"),
            "os_version": os_info.get("version", "Unknown"),
            "agent_status": status,
            "is_protected": status == "active",
            "av_status": "Enabled" if status == "active" else "Disabled",
            "edr_status": "Active" if status == "active" else "Inactive",
            "encryption_status": "Compliant" if status == "active" else "Non-Compliant",
            "source_system": "Wazuh",
            "last_seen": raw_agent.get("lastKeepAlive")
        }

    @staticmethod
    def normalize_vulnerability(raw_vuln: Dict[str, Any]) -> Dict[str, Any]:
        return {
            "cve_id": raw_vuln.get("vulnerability_id"),
            "title": raw_vuln.get("title"),
            "severity": raw_vuln.get("severity", "Medium"),
            "cvss_score": float(raw_vuln.get("cvss_score", 5.0)),
            "affected_system": f"Agent-{raw_vuln.get('agent_id')}",
            "package_name": raw_vuln.get("package_name"),
            "package_version": raw_vuln.get("package_version"),
            "status": "Awaiting Patch",
            "aging_days": 14,
            "detected_at": raw_vuln.get("detected_at")
        }
