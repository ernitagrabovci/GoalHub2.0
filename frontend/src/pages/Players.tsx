import { Link } from "react-router-dom";
import { motion } from "framer-motion";
import {
  Target,
  Zap,
  BarChart3,
  Shield,
  TrendingUp,
  MapPin,
  Clock,
  Star,
} from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const statIcons = [Target, Zap, BarChart3, Shield, TrendingUp, MapPin, Clock, Star];

function CalendarMock({ lang }: { lang: "sq" | "en" }) {
  const days = lang === "sq"
    ? ["H", "M", "M", "E", "P", "S", "D"]
    : ["M", "T", "W", "T", "F", "S", "S"];
  const sessions = [1, 3, 5];
  const matchDay = 6;

  return (
    <div className="grid grid-cols-7 gap-2 text-center">
      {days.map((d, i) => (
        <div key={i}>
          <span className="font-mono text-xs text-[#408A71]">{d}</span>
          <div className="mt-1 relative">
            <span className="font-mono text-xs text-[#408A71]">{i + 1}</span>
            {sessions.includes(i) && (
              <span className="absolute -bottom-2 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full bg-[#408A71]" />
            )}
            {i === matchDay && (
              <span className="absolute -bottom-2 left-1/2 -translate-x-1/2 w-3 h-1 rounded-full bg-[#B0E4CC]" />
            )}
          </div>
        </div>
      ))}
    </div>
  );
}

export default function Players() {
  const { lang } = useLanguage();
  const statsData = txt.players.stats;

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.players.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.players.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Track Everything */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection>
          <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] lowercase">
            {txt.players.trackH2[lang]}
          </h2>
        </AnimatedSection>

        <AnimatedStagger
          className="grid grid-cols-2 md:grid-cols-4 gap-4 mt-12"
          staggerDelay={0.05}
          variant="scaleIn"
        >
          {statsData.map((s, i) => {
            const StatIcon = statIcons[i] || Target;
            return (
            <AnimatedItem key={s.label.en} variant="scaleIn">
              <CardMotion>
                <div className="bg-[#091413] border border-[#285A48] rounded-lg p-6 text-center hover:border-[#408A71] hover:shadow-glow transition-all duration-300">
                  <StatIcon className="w-6 h-6 text-[#408A71] mx-auto" />
                  <p className="font-mono text-2xl text-[#B0E4CC] mt-3">
                    {[24, 18, "87%", 42, "12.4km", "hot zones", "89'", 8.2][i]}
                  </p>
                  <p className="text-xs text-[#408A71] lowercase mt-1">
                    {s.label[lang]}
                  </p>
                </div>
              </CardMotion>
            </AnimatedItem>
          );})}
        </AnimatedStagger>
      </section>

      {/* See Your Progress */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.players.progress.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.players.progress.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/player-ratings.png"
              alt="player ratings progress"
              variant="vertical-top"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Know Your Strengths */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.players.strengths.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.players.strengths.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/liste-of-players.png"
              alt="player profiles list"
              variant="vertical-bottom"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Never Miss a Session */}
      <section className="px-6 py-16 max-w-lg mx-auto">
        <AnimatedSection variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.players.calendar.h2[lang]}
          </h2>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <motion.div
            className="bg-[#0D1F1C] border border-[#285A48] rounded-lg p-6 mt-8"
            whileHover={{ scale: 1.01, borderColor: "#408A71" }}
            transition={{ duration: 0.2 }}
          >
            <span className="font-mono text-xs uppercase text-[#408A71]">
              {txt.players.calendar.week[lang]}
            </span>
            <CalendarMock lang={lang} />
            <div className="flex items-center gap-4 mt-4 text-xs text-[#408A71]">
              <span className="flex items-center gap-1">
                <span className="w-1.5 h-1.5 rounded-full bg-[#408A71]" />
                {txt.players.calendar.training[lang]}
              </span>
              <span className="flex items-center gap-1">
                <span className="w-3 h-1 rounded-full bg-[#B0E4CC]" />
                {txt.players.calendar.match[lang]}
              </span>
            </div>
          </motion.div>
        </AnimatedSection>
      </section>

      {/* CTA */}
      <section className="px-6 py-24 text-center">
        <AnimatedSection>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg hover:scale-[1.02] active:scale-[0.98] transition-transform lowercase"
          >
            {txt.players.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
