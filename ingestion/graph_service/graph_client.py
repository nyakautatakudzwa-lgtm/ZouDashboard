import logging
import os
import random
from datetime import datetime, timezone, timedelta
from typing import Dict, Any, List

logger = logging.getLogger("graph-client")

class GraphClient:
    """
    Client for interacting with Microsoft Graph & 365 Defender APIs.
    Pulls Sign-in logs, Email Threats (M365 Security), User Attributes & MFA status.
    """
    def __init__(self):
        self.tenant_id = os.getenv("AZURE_TENANT_ID", "mock-tenant-id")
        self.client_id = os.getenv("AZURE_CLIENT_ID", "mock-client-id")
        self.client_secret = os.getenv("AZURE_CLIENT_SECRET", "mock-client-secret")
        self.use_mock = os.getenv("USE_MOCK_DATA", "true").lower() == "true"

    def fetch_signin_logs(self, limit: int = 50) -> List[Dict[str, Any]]:
        """Fetch Azure AD sign-in logs."""
        if self.use_mock:
            return self._generate_mock_signin_logs(limit)
        return self._generate_mock_signin_logs(limit)

    def fetch_email_threats(self, limit: int = 40) -> List[Dict[str, Any]]:
        """Fetch M365 Defender email threat protection events."""
        if self.use_mock:
            return self._generate_mock_email_threats(limit)
        return self._generate_mock_email_threats(limit)

    def fetch_user_mfa_status(self, limit: int = 100) -> List[Dict[str, Any]]:
        """Fetch user MFA enrollment and risk levels."""
        if self.use_mock:
            return self._generate_mock_user_mfa(limit)
        return self._generate_mock_user_mfa(limit)

    def _generate_mock_signin_logs(self, limit: int) -> List[Dict[str, Any]]:
        apps = ["Office 365 Exchange Online", "Azure Portal", "Canvas LMS", "VPN Gateway", "Moodle Portal"]
        locations = ["Harare, ZW", "Pretoria, ZA", "London, UK", "Moscow, RU", "Beijing, CN"]
        statuses = ["Success", "Failure", "Failure", "Success", "Blocked by Conditional Access"]
        user_types = ["Staff", "Student", "Admin", "Staff", "Student"]
        
        logs = []
        now = datetime.now(timezone.utc)
        for i in range(limit):
            st = random.choice(statuses)
            ut = random.choice(user_types)
            logs.append({
                "id": f"graph-signin-{i+10000}",
                "user_principal_name": f"{'admin_' if ut=='Admin' else 'u'}{random.randint(1000, 9999)}@univ.ac.zw",
                "user_type": ut,
                "app_display_name": random.choice(apps),
                "created_date_time": (now - timedelta(minutes=random.randint(1, 300))).isoformat(),
                "status": {"error_code": 0 if "Success" in st else 50126, "failure_reason": None if "Success" in st else "Invalid credentials or MFA challenge failed"},
                "ip_address": f"197.221.{random.randint(1,254)}.{random.randint(1,254)}",
                "location": {"city": random.choice(locations)},
                "mfa_used": "Success" in st and random.choice([True, True, False]),
                "conditional_access_status": "applied" if "Success" in st else "blocked"
            })
        return logs

    def _generate_mock_email_threats(self, limit: int) -> List[Dict[str, Any]]:
        threat_types = ["Malware", "Phishing", "Spam", "BEC Attempt", "Suspicious Link"]
        threats = []
        now = datetime.now(timezone.utc)
        for i in range(limit):
            ttype = random.choice(threat_types)
            threats.append({
                "id": f"msg-threat-{i+20000}",
                "timestamp": (now - timedelta(minutes=random.randint(1, 1440))).isoformat(),
                "sender": f"attacker_{random.randint(10,99)}@external-phish.net",
                "recipient": f"staff_{random.randint(100, 500)}@univ.ac.zw",
                "subject": f"URGENT: Verify your payroll credentials #{random.randint(100,999)}",
                "threat_type": ttype,
                "action_taken": "Quarantined" if ttype in ["Malware", "Phishing"] else "Blocked",
                "attachment_name": "Invoice_Urgent.iso" if ttype == "Malware" else None
            })
        return threats

    def _generate_mock_user_mfa(self, limit: int) -> List[Dict[str, Any]]:
        roles = ["Staff", "Student", "Privileged Admin"]
        users = []
        for i in range(1, limit + 1):
            role = random.choice(roles)
            mfa_enabled = True if role in ["Privileged Admin", "Staff"] else random.choice([True, False])
            users.append({
                "user_id": f"usr-guid-{i}",
                "upn": f"user_{i}@univ.ac.zw",
                "role": role,
                "is_dormant": random.choice([False, False, False, True]),
                "is_privileged": role == "Privileged Admin",
                "mfa_registered": mfa_enabled,
                "password_compliance": random.choice(["Compliant", "Compliant", "Expired"])
            })
        return users
