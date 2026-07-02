import { useState, useEffect, useRef } from "react";
import { Link, useLocation } from "react-router-dom";
import { Target, Menu, X, ChevronDown, Globe } from "lucide-react";
import { motion, AnimatePresence } from "framer-motion";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const featureSubLinks = [
  { labelKey: "overview", path: "/features" },
  { labelKey: "forPlayers", path: "/players" },
  { labelKey: "forTrainers", path: "/trainers" },
  { labelKey: "forParents", path: "/parents" },
  { labelKey: "academy", path: "/academy" },
  { labelKey: "drills", path: "/drills" },
  { labelKey: "medical", path: "/medical" },
  { labelKey: "payments", path: "/payments" },
  { labelKey: "communications", path: "/communications" },
];

const navLinks = [
  { labelKey: "features", path: "/features", hasDropdown: true },
  { labelKey: "forTeams", path: "/#who-its-for" },
  { labelKey: "pricing", path: "/pricing" },
  { labelKey: "about", path: "/about" },
];

export default function Navigation() {
  const { lang, setLang, t } = useLanguage();
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isFeaturesOpen, setIsFeaturesOpen] = useState(false);
  const [isMobileFeaturesOpen, setIsMobileFeaturesOpen] = useState(false);
  const [isLangOpen, setIsLangOpen] = useState(false);
  const dropdownRef = useRef<HTMLDivElement>(null);
  const langRef = useRef<HTMLDivElement>(null);
  const location = useLocation();

  const nl = (key: keyof typeof txt.nav) => txt.nav[key][lang];

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 50);
    };
    window.addEventListener("scroll", handleScroll, { passive: true });
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  useEffect(() => {
    setIsMobileMenuOpen(false);
    setIsMobileFeaturesOpen(false);
  }, [location.pathname]);

  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target as Node)) {
        setIsFeaturesOpen(false);
      }
      if (langRef.current && !langRef.current.contains(e.target as Node)) {
        setIsLangOpen(false);
      }
    };
    document.addEventListener("mousedown", handleClickOutside);
    return () => document.removeEventListener("mousedown", handleClickOutside);
  }, []);

  const isActive = (path: string) => {
    if (path.startsWith("/#")) return false;
    return location.pathname === path;
  };

  const isInFeatures = location.pathname.startsWith("/features") ||
    featureSubLinks.some((l) => l.path === location.pathname);

  return (
    <motion.nav
      className="fixed z-50 top-3 left-0 right-0 flex justify-center px-4 pointer-events-none"
      initial={{ y: -20, opacity: 0 }}
      animate={{ y: 0, opacity: 1 }}
      transition={{ duration: 0.5, ease: [0.22, 1, 0.36, 1] }}
    >
      <div
        className={`w-full max-w-7xl pointer-events-auto transition-all duration-500 rounded-2xl ${
          isScrolled
            ? "bg-[#091413]/60 backdrop-blur-[50px] shadow-[0_8px_32px_rgba(0,0,0,0.4)] border border-white/[0.06]"
            : "bg-[#091413]/40 backdrop-blur-[50px] border border-white/[0.04]"
        }`}
      >
      <div className="px-6 h-16 flex items-center justify-between">
        {/* Logo */}
        <Link to="/" className="flex items-center gap-2 group">
            <img
              src="/screenshots/images/goalstack_logo3-removebg-preview.png"
              alt="GoalStack"
              className="w-20 h-20 object-contain brightness-200"
            />
        </Link>

        {/* Desktop Links */}
        <div className="hidden md:flex items-center gap-8">
          {navLinks.map((link) =>
            link.hasDropdown ? (
              <div key={link.labelKey} className="relative" ref={dropdownRef}>
                <button
                  onMouseEnter={() => setIsFeaturesOpen(true)}
                  onClick={() => setIsFeaturesOpen(!isFeaturesOpen)}
                  className="relative flex items-center gap-1 text-sm lowercase group"
                >
                  <span
                    className={`transition-colors duration-200 ${
                      isInFeatures
                        ? "text-[#B0E4CC] font-medium"
                        : "text-[#408A71] group-hover:text-[#B0E4CC]"
                    }`}
                  >
                    {nl(link.labelKey as keyof typeof txt.nav)}
                  </span>
                  <ChevronDown
                    className={`w-3 h-3 transition-transform duration-200 ${
                      isFeaturesOpen ? "rotate-180" : ""
                    } ${
                      isInFeatures
                        ? "text-[#B0E4CC]"
                        : "text-[#408A71] group-hover:text-[#B0E4CC]"
                    }`}
                  />
                  <motion.span
                    className="absolute -bottom-1 left-0 h-px bg-[#B0E4CC]"
                    initial={{ width: 0 }}
                    animate={{ width: isInFeatures ? "100%" : 0 }}
                    transition={{ duration: 0.25, ease: "easeOut" }}
                  />
                </button>

                <AnimatePresence>
                  {isFeaturesOpen && (
                    <motion.div
                      onMouseEnter={() => setIsFeaturesOpen(true)}
                      onMouseLeave={() => setIsFeaturesOpen(false)}
                      initial={{ opacity: 0, y: 8, scale: 0.96 }}
                      animate={{ opacity: 1, y: 0, scale: 1 }}
                      exit={{ opacity: 0, y: 8, scale: 0.96 }}
                      transition={{ duration: 0.2, ease: [0.22, 1, 0.36, 1] }}
                      className="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-[520px] bg-[#091413]/60 backdrop-blur-[50px] shadow-[0_8px_32px_rgba(0,0,0,0.4)] border border-white/[0.06] rounded-xl overflow-hidden"
                    >
                      <div className="grid grid-cols-3 gap-px bg-white/[0.06]">
                        {featureSubLinks.map((sub) => (
                          <Link
                            key={sub.labelKey}
                            to={sub.path}
                            onClick={() => setIsFeaturesOpen(false)}
                            className={`px-4 py-3 text-sm lowercase transition-colors duration-150 ${
                              isActive(sub.path)
                                ? "bg-white/[0.08] text-[#B0E4CC] font-medium"
                                : "bg-transparent text-[#408A71] hover:bg-white/[0.04] hover:text-[#B0E4CC]"
                            }`}
                          >
                            {nl(sub.labelKey as keyof typeof txt.nav)}
                          </Link>
                        ))}
                      </div>
                    </motion.div>
                  )}
                </AnimatePresence>
              </div>
            ) : (
              <Link
                key={link.labelKey}
                to={link.path}
                className="relative text-sm lowercase group"
              >
                <span
                  className={`transition-colors duration-200 ${
                    isActive(link.path)
                      ? "text-[#B0E4CC] font-medium"
                      : "text-[#408A71] group-hover:text-[#B0E4CC]"
                  }`}
                >
                  {nl(link.labelKey as keyof typeof txt.nav)}
                </span>
                <motion.span
                  className="absolute -bottom-1 left-0 h-px bg-[#B0E4CC]"
                  initial={{ width: 0 }}
                  whileHover={{ width: "100%" }}
                  animate={{ width: isActive(link.path) ? "100%" : 0 }}
                  transition={{ duration: 0.25, ease: "easeOut" }}
                />
              </Link>
            )
          )}

          {/* Language Switcher */}
          <div className="relative" ref={langRef}>
            <button
              onClick={() => setIsLangOpen(!isLangOpen)}
              className="flex items-center gap-1.5 text-sm text-[#408A71] hover:text-[#B0E4CC] transition-colors lowercase"
            >
              <Globe className="w-3.5 h-3.5" />
              <span className="font-medium">{lang === "sq" ? "SQ" : "EN"}</span>
            </button>
            <AnimatePresence>
              {isLangOpen && (
                <motion.div
                  initial={{ opacity: 0, y: 4, scale: 0.96 }}
                  animate={{ opacity: 1, y: 0, scale: 1 }}
                  exit={{ opacity: 0, y: 4, scale: 0.96 }}
                  transition={{ duration: 0.15 }}
                  className="absolute right-0 top-full mt-1 bg-[#091413]/60 backdrop-blur-[50px] shadow-[0_8px_32px_rgba(0,0,0,0.4)] border border-white/[0.06] rounded-lg overflow-hidden min-w-[100px]"
                >
                  <button
                    onClick={() => { setLang("sq"); setIsLangOpen(false); }}
                    className={`w-full px-4 py-2 text-sm text-left lowercase transition-colors ${
                      lang === "sq" ? "text-[#B0E4CC] bg-white/[0.08]" : "text-[#408A71] hover:bg-white/[0.04] hover:text-[#B0E4CC]"
                    }`}
                  >
                    Shqip
                  </button>
                  <button
                    onClick={() => { setLang("en"); setIsLangOpen(false); }}
                    className={`w-full px-4 py-2 text-sm text-left lowercase transition-colors ${
                      lang === "en" ? "text-[#B0E4CC] bg-white/[0.08]" : "text-[#408A71] hover:bg-white/[0.04] hover:text-[#B0E4CC]"
                    }`}
                  >
                    English
                  </button>
                </motion.div>
              )}
            </AnimatePresence>
          </div>
        </div>

        {/* Desktop Right */}
        <div className="hidden md:flex items-center gap-4">
          <Link
            to="/login"
            className="text-sm bg-[#B0E4CC] text-[#091413] px-5 py-2.5 rounded-md font-medium hover:scale-[1.02] active:scale-[0.98] transition-transform lowercase"
          >
            {txt.nav.signup[lang]}
          </Link>
        </div>

        {/* Mobile Hamburger */}
        <button
          className="md:hidden text-[#B0E4CC]"
          onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
        >
          <motion.div
            animate={{ rotate: isMobileMenuOpen ? 90 : 0 }}
            transition={{ duration: 0.3 }}
          >
            {isMobileMenuOpen ? (
              <X className="w-6 h-6" />
            ) : (
              <Menu className="w-6 h-6" />
            )}
          </motion.div>
        </button>
      </div>

      {/* Mobile Menu */}
      <AnimatePresence>
        {isMobileMenuOpen && (
          <motion.div
            initial={{ height: 0, opacity: 0 }}
            animate={{ height: "auto", opacity: 1 }}
            exit={{ height: 0, opacity: 0 }}
            transition={{ duration: 0.3, ease: [0.22, 1, 0.36, 1] }}
            className="md:hidden overflow-hidden bg-[#091413] border-b border-[#285A48]"
          >
            <div className="px-6 py-4 flex flex-col gap-4">
              {navLinks.map((link, i) =>
                link.hasDropdown ? (
                  <motion.div
                    key={link.labelKey}
                    initial={{ opacity: 0, x: -20 }}
                    animate={{ opacity: 1, x: 0 }}
                    transition={{ delay: i * 0.05, duration: 0.3 }}
                  >
                    <button
                      onClick={() => setIsMobileFeaturesOpen(!isMobileFeaturesOpen)}
                      className="flex items-center gap-1 text-sm lowercase w-full text-left transition-colors"
                    >
                      <span
                        className={`transition-colors ${
                          isInFeatures
                            ? "text-[#B0E4CC] font-medium"
                            : "text-[#408A71] hover:text-[#B0E4CC]"
                        }`}
                      >
                        {nl(link.labelKey as keyof typeof txt.nav)}
                      </span>
                      <ChevronDown
                        className={`w-3 h-3 transition-transform duration-200 ${
                          isMobileFeaturesOpen ? "rotate-180" : ""
                        } ${
                          isInFeatures ? "text-[#B0E4CC]" : "text-[#408A71]"
                        }`}
                      />
                    </button>
                    <AnimatePresence>
                      {isMobileFeaturesOpen && (
                        <motion.div
                          initial={{ height: 0, opacity: 0 }}
                          animate={{ height: "auto", opacity: 1 }}
                          exit={{ height: 0, opacity: 0 }}
                          transition={{ duration: 0.2 }}
                          className="overflow-hidden"
                        >
                          <div className="pl-4 mt-2 flex flex-col gap-2 border-l border-[#285A48]">
                            {featureSubLinks.map((sub) => (
                              <Link
                                key={sub.labelKey}
                                to={sub.path}
                                className={`text-sm lowercase transition-colors ${
                                  isActive(sub.path)
                                    ? "text-[#B0E4CC] font-medium"
                                    : "text-[#408A71] hover:text-[#B0E4CC]"
                                }`}
                              >
                                {nl(sub.labelKey as keyof typeof txt.nav)}
                              </Link>
                            ))}
                          </div>
                        </motion.div>
                      )}
                    </AnimatePresence>
                  </motion.div>
                ) : (
                  <motion.div
                    key={link.labelKey}
                    initial={{ opacity: 0, x: -20 }}
                    animate={{ opacity: 1, x: 0 }}
                    transition={{ delay: i * 0.05, duration: 0.3 }}
                  >
                    <Link
                      to={link.path}
                      className={`text-sm lowercase transition-colors ${
                        isActive(link.path)
                          ? "text-[#B0E4CC] font-medium"
                          : "text-[#408A71] hover:text-[#B0E4CC]"
                      }`}
                    >
                      {nl(link.labelKey as keyof typeof txt.nav)}
                    </Link>
                  </motion.div>
                )
              )}

              {/* Mobile language switcher */}
              <motion.div
                initial={{ opacity: 0, x: -20 }}
                animate={{ opacity: 1, x: 0 }}
                transition={{ delay: navLinks.length * 0.05, duration: 0.3 }}
                className="flex items-center gap-2 border-t border-[#285A48] pt-4"
              >
                <button
                  onClick={() => { setLang("sq"); setIsMobileMenuOpen(false); }}
                  className={`text-sm lowercase px-3 py-1 rounded transition-colors ${
                    lang === "sq" ? "text-[#B0E4CC] bg-[#B0E4CC]/10" : "text-[#408A71]"
                  }`}
                >
                  Shqip
                </button>
                <button
                  onClick={() => { setLang("en"); setIsMobileMenuOpen(false); }}
                  className={`text-sm lowercase px-3 py-1 rounded transition-colors ${
                    lang === "en" ? "text-[#B0E4CC] bg-[#B0E4CC]/10" : "text-[#408A71]"
                  }`}
                >
                  English
                </button>
              </motion.div>

              <motion.div
                initial={{ opacity: 0, x: -20 }}
                animate={{ opacity: 1, x: 0 }}
                transition={{ delay: (navLinks.length + 1) * 0.05, duration: 0.3 }}
                className="flex flex-col gap-3"
              >
                <Link
                  to="/login"
                  className="text-sm bg-[#B0E4CC] text-[#091413] px-4 py-2.5 rounded-md font-medium text-center lowercase"
                >
                  {txt.nav.signup[lang]}
                </Link>
              </motion.div>
            </div>
          </motion.div>
        )}
      </AnimatePresence>
      </div>
    </motion.nav>
  );
}
