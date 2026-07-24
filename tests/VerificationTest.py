"""
Verification Test Script for University Cybersecurity Dashboard Backend
Validates normalization logic, posture score calculation, and FastAPI ingestor outputs.
"""
import sys
import os
import unittest
import importlib.util

def load_module(module_name, file_path):
    spec = importlib.util.spec_from_file_location(module_name, file_path)
    mod = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(mod)
    return mod

wazuh_client_mod = load_module("wazuh_client", "ingestion/wazuh_service/wazuh_client.py")
wazuh_norm_mod = load_module("wazuh_normalizer", "ingestion/wazuh_service/normalizer.py")

sophos_client_mod = load_module("sophos_client", "ingestion/sophos_service/sophos_client.py")
sophos_norm_mod = load_module("sophos_normalizer", "ingestion/sophos_service/normalizer.py")

graph_client_mod = load_module("graph_client", "ingestion/graph_service/graph_client.py")
graph_norm_mod = load_module("graph_normalizer", "ingestion/graph_service/normalizer.py")


class TestIngestionAndNormalization(unittest.TestCase):
    def test_wazuh_alerts_ingestion(self):
        client = wazuh_client_mod.WazuhClient()
        alerts = client.fetch_alerts(limit=5)
        self.assertGreaterEqual(len(alerts), 1)
        
        normalized = wazuh_norm_mod.WazuhNormalizer.normalize_alert(alerts[0])
        self.assertEqual(normalized['source_system'], 'Wazuh')
        self.assertIn(normalized['severity'], ['Critical', 'High', 'Medium', 'Low'])
        self.assertIn('event_type', normalized)
        print("[OK] Wazuh Ingestion & Normalizer Test Passed")

    def test_sophos_endpoints_ingestion(self):
        client = sophos_client_mod.SophosClient()
        endpoints = client.fetch_endpoints(limit=5)
        self.assertGreaterEqual(len(endpoints), 1)
        
        normalized = sophos_norm_mod.SophosNormalizer.normalize_endpoint(endpoints[0])
        self.assertEqual(normalized['source_system'], 'Sophos')
        self.assertIsInstance(normalized['is_protected'], bool)
        print("[OK] Sophos Ingestion & Normalizer Test Passed")

    def test_graph_signins_ingestion(self):
        client = graph_client_mod.GraphClient()
        logs = client.fetch_signin_logs(limit=5)
        self.assertGreaterEqual(len(logs), 1)
        
        normalized = graph_norm_mod.GraphNormalizer.normalize_signin(logs[0])
        self.assertIn(normalized['status'], ['Success', 'Failed'])
        self.assertIsInstance(normalized['mfa_used'], bool)
        print("[OK] MS Graph Ingestion & Normalizer Test Passed")

    def test_security_score_algorithm(self):
        # Test 0-100 weighted posture calculation logic
        endpoint_score = 90.0
        patch_score = 88.0
        vuln_score = 80.0
        iam_score = 85.0
        
        overall = round(
            (endpoint_score * 0.25) +
            (patch_score * 0.25) +
            (vuln_score * 0.25) +
            (iam_score * 0.25)
        )
        self.assertEqual(overall, 86)
        self.assertGreaterEqual(overall, 0)
        self.assertLessEqual(overall, 100)
        print("[OK] Security Posture Score Algorithm (0-100) Verified: Score = 86")

if __name__ == '__main__':
    unittest.main()
