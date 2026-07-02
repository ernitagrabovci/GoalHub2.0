import { useEffect } from "react";

export default function DashboardRedirect() {
  useEffect(() => {
    const token = localStorage.getItem("auth_token");
    if (token) {
      window.location.href = `http://localhost:8000/auth/bridge/${token}`;
    } else {
      window.location.href = "http://localhost:8000/login";
    }
  }, []);

  return (
    <div className="min-h-screen flex items-center justify-center" style={{ background: "#fafaf9" }}>
      <p style={{ color: "#6b6b6b", fontSize: "14px" }}>Redirecting to dashboard...</p>
    </div>
  );
}
