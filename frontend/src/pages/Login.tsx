import { useState } from "react";
import { Link } from "react-router-dom";
import { GoogleLogin } from "@react-oauth/google";
import AnimatedSection from "@/components/AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";
import api from "@/lib/api";

export default function Login() {
  const { lang, t } = useLanguage();
  const [formData, setFormData] = useState({ email: "", password: "" });
  const [error, setError] = useState("");
  const [shouldSignup, setShouldSignup] = useState(false);
  const [loading, setLoading] = useState(false);

  const doBridge = (token: string) => {
    window.location.href = `http://localhost:8000/auth/bridge/${token}`;
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setShouldSignup(false);

    if (!formData.email || !formData.password) {
      setError(lang === "sq" ? "Plotësoni të gjitha fushat" : "Please fill in all fields");
      return;
    }

    setLoading(true);
    try {
      const { data } = await api.post("/auth/login", formData);
      localStorage.setItem("auth_token", data.token);
      localStorage.setItem("auth_user", JSON.stringify(data.user));
      doBridge(data.token);
    } catch (err: any) {
      const msg = err?.response?.data?.message;
      setError(msg || (lang === "sq" ? "Email ose fjalëkalim i gabuar" : "Invalid email or password"));
    } finally {
      setLoading(false);
    }
  };

  const handleGoogleSuccess = async (credentialResponse: any) => {
    setError("");
    setShouldSignup(false);
    setLoading(true);
    try {
      const { data } = await api.post("/auth/google/login", { credential: credentialResponse.credential });
      localStorage.setItem("auth_token", data.token);
      localStorage.setItem("auth_user", JSON.stringify(data.user));
      doBridge(data.token);
    } catch (err: any) {
      if (err?.response?.status === 404) {
        setShouldSignup(true);
        setError(lang === "sq"
          ? "Nuk u gjet asnjë llogari me këtë email. Ju lutemi regjistrohuni së pari."
          : "No account found with this email. Please sign up first.");
      } else {
        setError(lang === "sq" ? "Kyçja me Google dështoi" : "Google sign-in failed");
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-[100dvh] flex items-center justify-center px-6 py-16 relative z-10">
      <AnimatedSection className="w-full max-w-[440px]">
        <div className="bg-[#091413] border border-[#285A48] rounded-lg p-8 md:p-12">
          <h1 className="text-3xl font-bold text-[#B0E4CC] lowercase text-center">
            {txt.login.h1[lang]}
          </h1>

          <form onSubmit={handleSubmit} className="mt-8 space-y-4">
            <input
              type="email"
              placeholder={txt.login.email[lang]}
              value={formData.email}
              onChange={(e) => setFormData({ ...formData, email: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <input
              type="password"
              placeholder={txt.login.password[lang]}
              value={formData.password}
              onChange={(e) => setFormData({ ...formData, password: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <button
              type="submit"
              disabled={loading}
              className="w-full bg-[#B0E4CC] text-[#091413] py-2.5 rounded-md font-medium text-sm lowercase hover:scale-[1.02] active:scale-[0.98] transition-transform disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {loading ? (lang === "sq" ? "Duke u kyçur..." : "Logging in...") : txt.login.submit[lang]}
            </button>
          </form>

          {error && !shouldSignup && (
            <p className="text-sm text-red-400 text-center mt-3">{error}</p>
          )}
          {error && shouldSignup && (
            <p className="text-sm text-red-400 text-center mt-3">
              {lang === "sq" ? (
                <>Nuk u gjet asnjë llogari. <Link to="/signup" className="text-[#B0E4CC] hover:underline">Regjistrohuni këtu</Link></>
              ) : (
                <>No account found. <Link to="/signup" className="text-[#B0E4CC] hover:underline">Sign up here</Link></>
              )}
            </p>
          )}

          <p className="text-sm text-[#408A71] text-center mt-4 hover:text-[#B0E4CC] transition-colors cursor-pointer">
            {txt.login.forgot[lang]}
          </p>

          <div className="relative my-6">
            <div className="absolute inset-0 flex items-center">
              <div className="w-full border-t border-[#285A48]" />
            </div>
            <div className="relative flex justify-center">
              <span className="bg-[#091413] px-2 text-xs text-[#408A71]">
                {t("ose", "or")}
              </span>
            </div>
          </div>

          <div className="flex justify-center">
            <div className="rounded-md overflow-hidden border border-[#285A48] hover:border-[#408A71] transition-colors duration-200">
              <GoogleLogin
                onSuccess={handleGoogleSuccess}
                onError={() => setError(lang === "sq" ? "Google hyrja dështoi" : "Google sign-in failed")}
                size="large"
                shape="rectangular"
                theme="filled_black"
                text="signin_with"
                width={320}
              />
            </div>
          </div>

          <p className="text-sm text-[#408A71] text-center mt-6">
            {txt.login.noAccount[lang].split("?")[0]}?{" "}
            <Link to="/signup" className="text-[#B0E4CC] hover:underline">
              {txt.login.noAccount[lang].includes("Regjistrohu") ? "Regjistrohu" : "sign up"}
            </Link>
          </p>
        </div>
      </AnimatedSection>
    </div>
  );
}
