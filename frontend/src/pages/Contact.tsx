import { useState } from "react";
import { Mail, Twitter, Instagram, Youtube, Check } from "lucide-react";
import AnimatedSection from "@/components/AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";
import api from "@/lib/api";

export default function Contact() {
  const { lang, t } = useLanguage();
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    subject: "",
    message: "",
  });
  const [sending, setSending] = useState(false);
  const [sent, setSent] = useState(false);
  const [error, setError] = useState("");

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setSent(false);

    if (!formData.name || !formData.email || !formData.subject || !formData.message) {
      setError(lang === "sq" ? "Plotësoni të gjitha fushat" : "Please fill in all fields");
      return;
    }

    setSending(true);
    try {
      await api.post("/contact", formData);
      setSent(true);
      setFormData({ name: "", email: "", subject: "", message: "" });
    } catch {
      setError(lang === "sq" ? "Mesazhi nuk u dërgua. Provo përsëri." : "Failed to send. Please try again.");
    } finally {
      setSending(false);
    }
  };

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.contact.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.contact.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Contact Form */}
      <section className="px-6 py-16 max-w-4xl mx-auto">
        <AnimatedSection className="grid grid-cols-1 md:grid-cols-2 gap-16">
          {/* Form */}
          <form onSubmit={handleSubmit} className="space-y-4">
            <input
              type="text"
              placeholder={txt.contact.form.name[lang]}
              value={formData.name}
              onChange={(e) => setFormData({ ...formData, name: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <input
              type="email"
              placeholder={txt.contact.form.email[lang]}
              value={formData.email}
              onChange={(e) => setFormData({ ...formData, email: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <input
              type="text"
              placeholder={txt.contact.form.role[lang]}
              value={formData.subject}
              onChange={(e) => setFormData({ ...formData, subject: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors"
            />
            <textarea
              placeholder={txt.contact.form.message[lang]}
              rows={5}
              value={formData.message}
              onChange={(e) => setFormData({ ...formData, message: e.target.value })}
              className="w-full bg-[#091413] border border-[#285A48] rounded-md px-4 py-3 text-sm text-[#B0E4CC] placeholder:text-[#408A71]/40 focus:border-[#408A71] focus:outline-none transition-colors resize-none"
            />
            {error && (
              <p className="text-sm text-red-400 text-center">{error}</p>
            )}
            {sent && (
              <p className="text-sm text-[#B0E4CC] text-center flex items-center justify-center gap-2">
                <Check className="w-4 h-4" />
                {lang === "sq" ? "Mesazhi u dërgua me sukses!" : "Message sent successfully!"}
              </p>
            )}
            <button
              type="submit"
              disabled={sending}
              className="w-full bg-[#B0E4CC] text-[#091413] py-2.5 rounded-md font-medium text-sm lowercase hover:scale-[1.02] active:scale-[0.98] transition-transform disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {sending
                ? (lang === "sq" ? "Duke dërguar..." : "Sending...")
                : txt.contact.form.submit[lang]}
            </button>
          </form>

          {/* Contact Info */}
          <div>
            <div className="flex items-center gap-3 mt-4 md:mt-0">
              <Mail className="w-5 h-5 text-[#408A71]" />
              <span className="text-[#B0E4CC]">{txt.contact.direct.email}</span>
            </div>

            <div className="flex items-center gap-4 mt-6">
              <a href="#" className="text-[#408A71] hover:text-[#B0E4CC] transition-colors">
                <Twitter className="w-5 h-5" />
              </a>
              <a href="#" className="text-[#408A71] hover:text-[#B0E4CC] transition-colors">
                <Instagram className="w-5 h-5" />
              </a>
              <a href="#" className="text-[#408A71] hover:text-[#B0E4CC] transition-colors">
                <Youtube className="w-5 h-5" />
              </a>
            </div>

            <p className="text-sm text-[#408A71] mt-8">
              {txt.contact.direct.hours[lang]}
            </p>
            <p className="text-xs text-[#408A71]/70 mt-2">
              {txt.contact.direct.urgent[lang]}
            </p>
          </div>
        </AnimatedSection>
      </section>
    </div>
  );
}
