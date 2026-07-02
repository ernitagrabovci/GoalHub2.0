import { Link } from "react-router-dom";
import { Target, Twitter, Instagram, Youtube } from "lucide-react";
import AnimatedSection, { AnimatedStagger, AnimatedItem } from "./AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const productLinks = [
  { key: "features", path: "/features" },
  { key: "forPlayers", path: "/players" },
  { key: "forTrainers", path: "/trainers" },
  { key: "forParents", path: "/parents" },
  { key: "academy", path: "/academy" },
  { key: "drills", path: "/drills" },
  { key: "medical", path: "/medical" },
  { key: "payments", path: "/payments" },
  { key: "communications", path: "/communications" },
  { key: "pricing", path: "/pricing" },
];

const companyLinks = [
  { key: "about", path: "/about" },
  { key: "blog", path: "#" },
  { key: "careers", path: "#" },
  { key: "contact", path: "/contact" },
];

const legalLinks = [
  { key: "privacy", path: "/privacy" },
  { key: "terms", path: "/terms" },
  { key: "cookies", path: "#" },
];

export default function Footer() {
  const { lang, t } = useLanguage();

  const fl = (key: keyof typeof txt.footer) => txt.footer[key][lang];
  const nl = (key: keyof typeof txt.nav) => txt.nav[key][lang];

  return (
    <footer className="bg-[#091413] border-t border-[#285A48] relative z-10">
      <div className="max-w-7xl mx-auto px-6 py-16">
        <AnimatedStagger
          className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12"
          staggerDelay={0.08}
          variant="fadeIn"
        >
          {/* Logo & Description */}
          <AnimatedItem variant="fadeIn">
            <div className="lg:col-span-2">
              <Link to="/" className="flex items-center gap-2 group">
                <img
                  src="/screenshots/images/goalstack_logo3-removebg-preview.png"
                  alt="GoalStack"
                  className="w-12 h-12 object-contain group-hover:scale-110 transition-transform duration-300"
                />
              </Link>
              <p className="text-sm text-[#408A71] mt-4 max-w-[250px]">
                {fl("description")}
              </p>
            </div>
          </AnimatedItem>

          {/* Product */}
          <AnimatedItem variant="fadeIn">
            <div>
              <h4 className="text-sm text-[#B0E4CC] font-semibold uppercase tracking-wider">
                {fl("platform")}
              </h4>
              <ul className="mt-4 flex flex-col gap-2">
                {productLinks.map((link) => (
                  <li key={link.key}>
                    <Link
                      to={link.path}
                      className="text-sm text-[#408A71] hover:text-[#B0E4CC] transition-colors lowercase inline-block hover:translate-x-1 transition-transform duration-200"
                    >
                      {nl(link.key as keyof typeof txt.nav)}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          </AnimatedItem>

          {/* Company */}
          <AnimatedItem variant="fadeIn">
            <div>
              <h4 className="text-sm text-[#B0E4CC] font-semibold uppercase tracking-wider">
                {fl("company")}
              </h4>
              <ul className="mt-4 flex flex-col gap-2">
                {companyLinks.map((link) => (
                  <li key={link.key}>
                    <Link
                      to={link.path}
                      className="text-sm text-[#408A71] hover:text-[#B0E4CC] transition-colors lowercase inline-block hover:translate-x-1 transition-transform duration-200"
                    >
                      {fl(link.key as keyof typeof txt.footer)}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          </AnimatedItem>

          {/* Legal */}
          <AnimatedItem variant="fadeIn">
            <div>
              <h4 className="text-sm text-[#B0E4CC] font-semibold uppercase tracking-wider">
                {fl("legal")}
              </h4>
              <ul className="mt-4 flex flex-col gap-2">
                {legalLinks.map((link) => (
                  <li key={link.key}>
                    <Link
                      to={link.path}
                      className="text-sm text-[#408A71] hover:text-[#B0E4CC] transition-colors lowercase inline-block hover:translate-x-1 transition-transform duration-200"
                    >
                      {fl(link.key as keyof typeof txt.footer)}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          </AnimatedItem>
        </AnimatedStagger>

        {/* Bottom Bar */}
        <AnimatedSection variant="fadeIn" delay={0.3}>
          <div className="border-t border-[#285A48] mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p className="text-xs text-[#408A71]">
              {fl("copyright")}
            </p>
            <div className="flex items-center gap-6">
              <span className="text-xs text-[#408A71] font-mono lowercase">
                {fl("madeFor")}
              </span>
              <div className="flex items-center gap-4">
                <a href="#" className="text-[#408A71] hover:text-[#B0E4CC] hover:scale-110 transition-all duration-200">
                  <Twitter className="w-4 h-4" />
                </a>
                <a href="#" className="text-[#408A71] hover:text-[#B0E4CC] hover:scale-110 transition-all duration-200">
                  <Instagram className="w-4 h-4" />
                </a>
                <a href="#" className="text-[#408A71] hover:text-[#B0E4CC] hover:scale-110 transition-all duration-200">
                  <Youtube className="w-4 h-4" />
                </a>
              </div>
            </div>
          </div>
        </AnimatedSection>
      </div>
    </footer>
  );
}
