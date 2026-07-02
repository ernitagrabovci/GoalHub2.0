import { Link, useLocation } from "react-router-dom";
import { useEffect, useState } from "react";
import { motion } from "framer-motion";
import {
  User,
  ClipboardList,
  Eye,
  Check,
  Quote,
  ArrowRight,
} from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import AccordionItem from "@/components/AccordionItem";
import DemoOverlay from "@/components/DemoOverlay";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

/* ─── Staggered hero child ─── */
function HeroItem({
  children,
  delay,
}: {
  children: React.ReactNode;
  delay: number;
}) {
  return (
    <motion.div
      initial={{ opacity: 0, y: 20 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ duration: 0.6, delay, ease: [0.22, 1, 0.36, 1] }}
    >
      {children}
    </motion.div>
  );
}

/* ─── Data ─── */
const trustedAcademies = [
  "FC ACADEMY",
  "UNITED YOUTH",
  "CITY STARS",
  "ROYAL KICKERS",
  "EAGLES FC",
  "PHOENIX XI",
];

const testimonials = [
  {
    quote: "goalhub transformed how we track player development. the insights we get after every match are invaluable.",
    name: "marcus chen",
    role: "head coach",
    academy: "eagles youth academy",
  },
  {
    quote: "our parents love the match reports. they finally feel connected to what happens on the pitch.",
    name: "sarah okonkwo",
    role: "academy director",
    academy: "phoenix fc",
  },
  {
    quote: "as a player, seeing my stats after every game pushes me to improve. it's like having a personal analyst.",
    name: "leo martinez",
    role: "u18 captain",
    academy: "united stars",
  },
];

const featureScreenshots: Record<string, string> = {
  barchart: "/screenshots/images/reports.png",
  linechart: "/screenshots/images/player-ratings.png",
  roster: "/screenshots/images/my-team.png",
};

/* ─── Page ─── */
export default function Home() {
  const location = useLocation();
  const { lang, t } = useLanguage();
  const [showDemo, setShowDemo] = useState(false);

  useEffect(() => {
    if (location.hash === "#who-its-for") {
      const el = document.getElementById("who-its-for");
      if (el) {
        setTimeout(() => el.scrollIntoView({ behavior: "smooth" }), 450);
      }
    }
  }, [location]);

  const whos = txt.whoItsFor;

  return (
    <div className="pt-16">
      {/* ── HERO ── */}
      <section className="relative px-6 pt-20 pb-16 text-center max-w-5xl mx-auto overflow-hidden">
        <HeroItem delay={0}>
          <div className="inline-flex items-center gap-2 bg-[#091413] border border-[#285A48] rounded-full px-3 py-1">
            <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6" />
            <span className="text-xs text-[#408A71]">{txt.hero.badge[lang]}</span>
          </div>
        </HeroItem>

        <HeroItem delay={0.1}>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] mt-8 lowercase tracking-tight max-w-[900px] mx-auto">
            {txt.hero.h1[lang]}
          </h1>
        </HeroItem>

        <HeroItem delay={0.2}>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px] mx-auto">
            {txt.hero.subtitle[lang]}
          </p>
        </HeroItem>

        <HeroItem delay={0.3}>
          <div className="flex flex-col sm:flex-row items-center justify-center gap-4 mt-10">
            <motion.div whileHover={{ scale: 1.03 }} whileTap={{ scale: 0.98 }}>
              <Link
                to="/login"
                className="inline-block bg-[#B0E4CC] text-[#091413] px-8 py-3 rounded-md font-medium text-base lowercase"
              >
                {txt.hero.ctaPrimary[lang]}
              </Link>
            </motion.div>
            <button
              onClick={() => setShowDemo(true)}
              className="border border-[#285A48] text-[#B0E4CC] px-8 py-3 rounded-md font-medium text-base hover:border-[#408A71] hover:bg-[#285A48]/20 transition-all lowercase cursor-pointer"
            >
              {txt.hero.ctaSecondary[lang]}
            </button>
          </div>
        </HeroItem>

        <HeroItem delay={0.4}>
          <div className="mt-16 max-w-5xl mx-auto">
            <AppScreenshot
              src="/screenshots/images/dashboard.png"
              alt="goalhub dashboard"
              priority
              variant="diagonal"
              videoSrc="/screenshots/images/Screen Recording 2026-06-09 091733 (1).mp4"
              cropBottom={6}
            />
          </div>
        </HeroItem>

        <HeroItem delay={0.5}>
          <div className="flex flex-wrap items-center justify-center gap-8 md:gap-12 mt-16">
            {[
              { num: "5", label: { sq: "Role të integruara", en: "Integrated Roles" } },
              { num: "14+", label: { sq: "Module", en: "Modules" } },
              { num: "100%", label: { sq: "Cloud", en: "Cloud" } },
              { num: "AI", label: { sq: "AI-Powered", en: "AI-Powered" } },
            ].map((stat) => (
              <motion.div
                key={stat.label.en}
                className="text-center"
                whileHover={{ scale: 1.1, y: -2 }}
                transition={{ duration: 0.2 }}
              >
                <div className="font-mono text-2xl text-[#B0E4CC]">
                  {stat.num}
                </div>
                <div className="text-xs text-[#408A71] lowercase mt-1">
                  {stat.label[lang]}
                </div>
              </motion.div>
            ))}
          </div>
          <p className="text-xs text-[#408A71]/60 mt-6">{txt.hero.socialProof[lang]}</p>
        </HeroItem>
      </section>

      {/* ── TRUSTED BY ── */}
      <section className="px-6 py-12">
        <AnimatedSection className="text-center" variant="fadeIn">
          <p className="text-xs uppercase tracking-wider text-[#408A71]">
            {t("i besuar nga akademi progresive", "trusted by forward-thinking academies")}
          </p>
          <motion.div
            className="flex flex-wrap items-center justify-center gap-8 md:gap-16 mt-6"
            initial={{ opacity: 0 }}
            whileInView={{ opacity: 1 }}
            viewport={{ once: true }}
            transition={{ staggerChildren: 0.08, delayChildren: 0.2 }}
          >
            {trustedAcademies.map((name) => (
              <motion.span
                key={name}
                initial={{ opacity: 0, y: 10 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                whileHover={{ scale: 1.05, color: "#B0E4CC" }}
                className="text-sm uppercase tracking-widest text-[#408A71]/30 font-medium transition-colors duration-300"
              >
                {name}
              </motion.span>
            ))}
          </motion.div>
        </AnimatedSection>
      </section>

      {/* ── ROLES ── */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] lowercase">
            {txt.roles.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-4 max-w-[600px] mx-auto">
            {txt.roles.subtitle[lang]}
          </p>
        </AnimatedSection>

        <AnimatedStagger
          className="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12"
          staggerDelay={0.1}
        >
          {[
            { key: "admin", link: "/features", icon: User },
            { key: "coach", link: "/features", icon: ClipboardList },
            { key: "player", link: "/players", icon: User },
            { key: "parent", link: "/parents", icon: Eye },
            { key: "finance", link: "/features", icon: ClipboardList },
          ].slice(0, 3).map((role) => {
            const r = txt.roles[role.key as keyof typeof txt.roles] as { title: { sq: string; en: string }; desc: { sq: string; en: string }; features: { sq: string[]; en: string[] } };
            return (
              <AnimatedItem key={role.key}>
                <CardMotion>
                  <Link
                    to={role.link}
                    className="block bg-[#091413] border border-[#285A48] rounded-lg p-8 h-full hover:border-[#408A71] hover:shadow-glow transition-all duration-300 group"
                  >
                    <role.icon className="w-6 h-6 text-[#408A71]" />
                    <h3 className="text-xl font-bold text-[#B0E4CC] lowercase mt-4">
                      {r.title[lang]}
                    </h3>
                    <p className="text-sm text-[#408A71]/80 mt-3">{r.desc[lang]}</p>
                    <ul className="mt-4 space-y-2">
                      {r.features[lang].slice(0, 3).map((f: string) => (
                        <li key={f} className="flex items-center gap-2 text-xs text-[#408A71]">
                          <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6 flex-shrink-0" />
                          {f}
                        </li>
                      ))}
                    </ul>
                    <span className="inline-flex items-center gap-1 text-sm text-[#408A71] group-hover:text-[#B0E4CC] mt-4 transition-colors">
                      {t("mëso më shumë", "learn more")} <ArrowRight className="w-3 h-3 group-hover:translate-x-1 transition-transform" />
                    </span>
                  </Link>
                </CardMotion>
              </AnimatedItem>
            );
          })}
        </AnimatedStagger>
      </section>

      {/* ── HOW IT WORKS ── */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <p className="text-xs uppercase tracking-wider text-[#408A71]">
            {t("si funksionon", "how it works")}
          </p>
          <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] mt-4 lowercase">
            {t("nga regjistrimi te raporti i parë në minuta.", "from signup to first match report in minutes.")}
          </h2>
        </AnimatedSection>

        <div className="relative mt-12">
          <motion.div
            className="hidden md:block absolute top-[30px] left-[16%] right-[16%] h-px bg-[#285A48] origin-left"
            initial={{ scaleX: 0 }}
            whileInView={{ scaleX: 1 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8, delay: 0.3, ease: [0.22, 1, 0.36, 1] }}
          />

          <AnimatedStagger
            className="grid grid-cols-1 md:grid-cols-3 gap-8 relative"
            staggerDelay={0.15}
          >
            {txt.home.howItWorks.map((step, i) => (
              <AnimatedItem key={i}>
                <div className="text-center md:text-left">
                  <motion.span
                    className="font-mono text-5xl text-[#B0E4CC]/40 inline-block"
                    whileHover={{ scale: 1.1, color: "#B0E4CC" }}
                    transition={{ duration: 0.2 }}
                  >
                    {`0${i + 1}`}
                  </motion.span>
                  <h3 className="text-lg text-[#B0E4CC] font-semibold lowercase mt-3">
                    {step.title[lang]}
                  </h3>
                  <p className="text-sm text-[#408A71] mt-2">{step.desc[lang]}</p>
                </div>
              </AnimatedItem>
            ))}
          </AnimatedStagger>
        </div>
      </section>

      {/* ── ONBOARDING SCREENSHOTS ── */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] lowercase">
            {t("filloni në minuta", "get started in minutes")}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2">
            {t("regjistrohu, regjistro lojtarët dhe fillo gjurmimin — pa konfigurim të ndërlikuar.", "sign up, register your players, and start tracking — no setup hassle.")}
          </p>
        </AnimatedSection>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
          <AnimatedSection variant="slideLeft">
            <AppScreenshot
              src="/screenshots/images/create-account.png"
              alt={t("krijo llogari", "create account")}
              caption={t("krijo llogarinë tënde falas", "create your free account")}
              variant="horizontal-right"
            />
          </AnimatedSection>
          <AnimatedSection variant="slideRight">
            <AppScreenshot
              src="/screenshots/images/register-player.png"
              alt={t("regjistro lojtar", "register player")}
              caption={t("regjistro lojtarin tënd të parë", "register your first player")}
              variant="horizontal-left"
            />
          </AnimatedSection>
        </div>
      </section>

      {/* ── FEATURE HIGHLIGHTS ── */}
      <section className="px-6 py-16 max-w-7xl mx-auto space-y-24">
        {txt.home.featureHighlights.map((feature, index) => (
          <AnimatedSection
            key={feature.title.en}
            variant={index % 2 === 0 ? "slideLeft" : "slideRight"}
          >
            <div className="grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-12 items-center">
              <div className={`${index % 2 === 1 ? "md:order-2 " : ""}md:col-span-2`}>
                <h3 className="text-2xl font-bold text-[#B0E4CC] lowercase">
                  {feature.title[lang]}
                </h3>
                <p className="text-sm text-[#408A71]/80 mt-3 max-w-[400px]">
                  {feature.body[lang]}
                </p>
                <ul className="mt-4 space-y-3">
                  {(feature as any).bullets[lang].map((bullet: string) => (
                    <motion.li
                      key={bullet}
                      className="flex items-center gap-2 text-sm"
                      initial={{ opacity: 0, x: -10 }}
                      whileInView={{ opacity: 1, x: 0 }}
                      viewport={{ once: true }}
                      transition={{ duration: 0.4 }}
                    >
                      <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6 flex-shrink-0" />
                      <span className="text-[#408A71]">{bullet}</span>
                    </motion.li>
                  ))}
                </ul>
              </div>

              <div className={`${index % 2 === 1 ? "md:order-1 " : ""}md:col-span-3`}>
                <AppScreenshot
                  src={featureScreenshots[["barchart", "linechart", "roster"][index]]}
                  alt={feature.title[lang]}
                  variant={["diagonal", "diagonal-alt", "vertical-bottom"][index]}
                />
              </div>
            </div>
          </AnimatedSection>
        ))}
      </section>

      {/* ── FAQ ── */}
      <section className="px-6 py-16 max-w-3xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <p className="text-xs uppercase tracking-wider text-[#408A71]">faq</p>
          <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] mt-4 lowercase">
            {t("pyetjet e shpeshta", "frequently asked questions")}
          </h2>
        </AnimatedSection>

        <AnimatedSection className="mt-12 space-y-3">
          {txt.faq.map((item) => (
            <AccordionItem
              key={item.q.en}
              question={item.q[lang]}
              answer={item.a[lang]}
            />
          ))}
        </AnimatedSection>
      </section>

      {/* ── FINAL CTA ── */}
      <section className="px-6 py-24 text-center max-w-3xl mx-auto">
        <AnimatedSection variant="zoomIn">
          <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] lowercase">
            {txt.ctaFinal.h2[lang]}
          </h2>
          <p className="text-base text-[#408A71] mt-4">
            {txt.ctaFinal.desc[lang]}
          </p>
          <motion.div whileHover={{ scale: 1.03 }} whileTap={{ scale: 0.98 }}>
            <Link
              to="/login"
              className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg mt-8 lowercase"
            >
              {txt.ctaFinal.cta[lang]}
            </Link>
          </motion.div>
          <Link
            to="/contact"
            className="inline-block text-sm text-[#408A71]/60 hover:text-[#408A71] mt-4 transition-colors lowercase"
          >
            {txt.ctaFinal.secondary[lang]}
          </Link>
        </AnimatedSection>
      </section>

      {/* ── DEMO OVERLAY ── */}
      <DemoOverlay
        isOpen={showDemo}
        onClose={() => setShowDemo(false)}
        lang={lang}
      />
    </div>
  );
}
