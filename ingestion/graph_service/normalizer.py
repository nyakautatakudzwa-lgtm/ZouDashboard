from datetime import datetime
from typing import Dict, Any

class GraphNormalizer:
    """Normalizes MS Graph API responses into unified PostgreSQL database models."""

    @staticmethod
    def normalize_signin(raw_log: Dict[str, Any]) -> Dict[str, Any]:
        st = raw_log.get("status", {})
        is_success = st.get("error_code") == 0
        loc = raw_log.get("location", {})
        
        return {
            "user_upn": raw_log.get("user_principal_name"),
            "user_type": raw_log.get("user_type", "Staff"),
            "app_name": raw_log.get("app_display_name"),
            "ip_address": raw_log.get("ip_address"),
            "location": loc.get("city", "Unknown"),
            "status": "Success" if is_success else "Failed",
            "failure_reason": st.get("failure_reason"),
            "mfa_used": raw_log.get("mfa_used", False),
            "conditional_access": raw_log.get("conditional_access_status", "not_applied"),
            "created_at": raw_log.get("created_date_time")
        }

    @staticmethod
    def normalize_email_threat(raw_threat: Dict[str, Any]) -> Dict[str, Any]:
        return {
            "sender": raw_threat.get("sender"),
            "recipient": raw_threat.get("recipient"),
            "subject": raw_threat.get("subject"),
            "threat_type": raw_threat.get("threat_type"),
            "action_taken": raw_threat.get("action_taken"),
            "has_attachment": raw_threat.get("attachment_name") is not None,
            "attachment_name": raw_threat.get("attachment_name"),
            "created_at": raw_threat.get("timestamp")
        }

    @staticmethod
    def normalize_user_mfa(raw_usr: Dict[str, Any]) -> Dict[str, Any]:
        return {
            "user_id": raw_usr.get("user_id"),
            "upn": raw_usr.get("upn"),
            "role": raw_usr.get("role"),
            "is_dormant": raw_usr.get("is_dormant", False),
            "is_privileged": raw_usr.get("is_privileged", False),
            "mfa_registered": raw_usr.get("mfa_registered", False),
            "password_compliance": raw_usr.get("password_compliance", "Compliant")
        }
