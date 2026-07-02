import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { GoogleLogin } from "@react-oauth/google";
import AnimatedSection from "@/components/AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";
import { useAuth } from "@/hooks/useAuth";

export default function Signup() {
  const { lang, t } = useLanguage();
  const { signupWithEmail, signupWithGoogle, isLoading } = useAuth();
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    password: "",
  });
  const [error, setError] = useState("");
  const [shouldLogin, setShouldLogin] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setShouldLogin(false);

    if (!formData.name || !formData.email || !formData.password) {
      setError(lang === "sq" ? "Plotësoni të gjitha fushat" : "Please fill in all fields");
      return;
    }

    try {
      const result = await signupWithEmail(formData.name, formData.email, formData.password);
      if (result.shouldLogin) {
        setShouldLogin(true);
        setError(lang === "sq"
          ? "Ju tashmë keni një llogari. Ju lutemi kyçuni."
          : "You already have an account. Please log in instead.");
      } else {
        navigate("/setup/payment");
      }
    } catch {
      setError(lang === "sq" ? "Regjistrimi dështoi" : "Sign up failed");
    }
  };

  const handleGoogleSuccess = async (credentialResponse: any) => {
    setError("");
    setShouldLogin(false);
    try {
      const result = await signupWithGoogle(credentialResponse.credential);
      if (result.shouldLogin) {
        setShouldLogin(true);
        setError(lang === "sq"
          ? "Ju tashmë keni një llogari. Ju lutemi kyçuni."
          : "You already have an account. Please log in instead.");
      } else {
        navigate("/setup/payment");
      }
    } catch {
      setError(lang === "sq" ? "Regjistrimi dështoi" : "Sign up failed");
    }
  };

  return (
    <div className="min-h-[100dvh] flex items-center justify-center px-6 py-16 relative z-10">
      <AnimatedSection className="w-full max-w-[440px]">
        <div className="bg-[#091413] border border-[#285A48] rounded-lg p-8 md:p-12">
          <h1 className="text-3xl font-bold text-[#B0E4CC] lowercase text-center">
            {txt.signup.h1[lang]}
          </h1>

          <form onSubmit={handleSubmit} className="mt-8 space-y-4">
            <input
              type="text"
              placeholder={txt.signup.name[lang]}
              value={formData.name}
              onChange={(e) => setFormData({ ...formData, name: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <input
              type="email"
              placeholder={txt.signup.email[lang]}
              value={formData.email}
              onChange={(e) => setFormData({ ...formData, email: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <input
              type="password"
              placeholder={txt.signup.password[lang]}
              value={formData.password}
              onChange={(e) => setFormData({ ...formData, password: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <button
              type="submit"
              disabled={isLoading}
              className="w-full bg-[#B0E4CC] text-[#091413] py-2.5 rounded-md font-medium text-sm lowercase hover:scale-[1.02] active:scale-[0.98] transition-transform disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {isLoading ? (lang === "sq" ? "Duke u regjistruar..." : "Signing up...") : txt.signup.submit[lang]}
            </button>
          </form>

          {error && !shouldLogin && (
            <p className="text-sm text-red-400 text-center mt-3">{error}</p>
          )}
          {error && shouldLogin && (
            <p className="text-sm text-red-400 text-center mt-3">
              {lang === "sq" ? (
                <>Ju tashmë keni një llogari. <Link to="/login" className="text-[#B0E4CC] hover:underline">Kyçuni këtu</Link></>
              ) : (
                <>You already have an account. <Link to="/login" className="text-[#B0E4CC] hover:underline">Log in here</Link></>
              )}
            </p>
          )}

          <p className="text-xs text-[#408A71]/60 text-center mt-4">
            {txt.signup.agree[lang]}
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
                onError={() => setError(lang === "sq" ? "Google hyrja dështoi" : "Google sign-up failed")}
                size="large"
                shape="rectangular"
                theme="filled_black"
                text="signup_with"
                width={320}
              />
            </div>
          </div>

          <p className="text-sm text-[#408A71] text-center mt-6">
            {txt.signup.hasAccount[lang].split("?")[0]}?{" "}
            <Link to="/login" className="text-[#B0E4CC] hover:underline">
              {txt.signup.hasAccount[lang].includes("Hyr") ? "Hyr" : "Log In"}
            </Link>
          </p>
        </div>
      </AnimatedSection>
    </div>
  );
}
