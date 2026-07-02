import { Link } from "react-router-dom";
import { motion } from "framer-motion";
import { CheckCircle } from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

function ActionsMock({ lang }: { lang: "sq" | "en" }) {
  const actions = [
    { player: "marco delgado", action: lang === "sq" ? "punoni në krosimet me të majtën" : "work on left-foot crossing", due: txt.trainers.actions.due[lang] },
    { player: "tunde okonkwo", action: lang === "sq" ? "përmirësoni duelet ajrore" : "improve aerial duels", due: txt.trainers.actions.dueMonday[lang] },
    { player: "lina rodriguez", action: lang === "sq" ? "praktikoni goditjet e penalltive" : "practice penalty kicks", due: txt.trainers.actions.dueWednesday[lang] },
    { player: "kai schmidt", action: lang === "sq" ? "ushtrime të pozicionimit mbrojtës" : "defensive positioning drills", due: txt.trainers.actions.due[lang] },
  ];

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      {actions.map((a) => (
        <div
          key={a.player}
          className="bg-[#091413] border border-[#285A48] rounded-lg p-6 hover:border-[#408A71] transition-all duration-300"
        >
          <p className="text-sm text-[#B0E4CC] font-medium">{a.player}</p>
          <p className="text-xs text-[#408A71] mt-1">{a.action}</p>
          <div className="flex items-center justify-between mt-4">
            <span className="text-xs text-[#408A71]">{a.due}</span>
            <CheckCircle className="w-3.5 h-3.5 text-[#408A71]" />
          </div>
        </div>
      ))}
    </div>
  );
}

function MessagesMock() {
  return (
    <div className="bg-[#0D1F1C] border border-[#285A48] rounded-lg p-6">
      <div className="space-y-4">
        <div>
          <div className="bg-[#285A48] rounded-lg rounded-bl-none px-4 py-3 inline-block max-w-[80%]">
            <p className="text-sm text-[#B0E4CC]">
              hi sarah, leo had a great game today. his positioning has improved
              a lot.
            </p>
          </div>
          <p className="text-[10px] text-[#408A71] mt-1 ml-1">
            coach martin — 3:45pm
          </p>
        </div>
        <div className="flex justify-end">
          <div>
            <div className="bg-[#091413] border border-[#285A48] rounded-lg rounded-br-none px-4 py-3 inline-block max-w-[80%]">
              <p className="text-sm text-[#408A71]">
                that&apos;s great to hear! thank you for the update.
              </p>
            </div>
            <p className="text-[10px] text-[#408A71] mt-1 mr-1 text-right">
              sarah — 4:02pm
            </p>
          </div>
        </div>
        <div>
          <div className="bg-[#285A48] rounded-lg rounded-bl-none px-4 py-3 inline-block max-w-[80%]">
            <p className="text-sm text-[#B0E4CC]">
              we&apos;re working on his left foot in training. i&apos;ll send
              you some drills to practice at home.
            </p>
          </div>
          <p className="text-[10px] text-[#408A71] mt-1 ml-1">
            coach martin — 4:05pm
          </p>
        </div>
      </div>
    </div>
  );
}

export default function Trainers() {
  const { lang } = useLanguage();

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.trainers.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.trainers.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Set Lineups */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.trainers.lineups.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.trainers.lineups.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/my-team.png"
              alt="team lineup management"
              variant="horizontal-left"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Assign Actions */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.trainers.actions.h2[lang]}
          </h2>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="slideLeft">
          <div className="mt-8">
            <ActionsMock lang={lang} />
          </div>
        </AnimatedSection>
      </section>

      {/* Monitor Performance */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.trainers.performance.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.trainers.performance.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/ndeshjet.png"
              alt="match statistics"
              variant="horizontal-right"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Manage Your Squad */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.trainers.squad.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.trainers.squad.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/team-list.png"
              alt="team roster list"
              variant="diagonal"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Communicate */}
      <section className="px-6 py-16 max-w-2xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.trainers.communicate.h2[lang]}
          </h2>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <motion.div
            className="mt-8"
            whileHover={{ scale: 1.01 }}
            transition={{ duration: 0.2 }}
          >
            <MessagesMock />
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
            {txt.trainers.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
