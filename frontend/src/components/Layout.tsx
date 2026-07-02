import { useState, useCallback, useEffect, useRef } from "react";
import { useLocation, Outlet } from "react-router-dom";
import { motion, AnimatePresence } from "framer-motion";
import type { ReactNode } from "react";
import Navigation from "./Navigation";
import Footer from "./Footer";
import AtmosphericFogBackground from "./effects/AtmosphericFogBackground";
import GridOverlay from "./effects/GridOverlay";
import RadialGlow from "./effects/RadialGlow";

interface LayoutProps {
  children?: ReactNode;
  simplifiedNav?: boolean;
}

const routeIndex: Record<string, number> = {
  "/": 0,
  "/features": 1,
  "/players": 2,
  "/trainers": 3,
  "/parents": 4,
  "/pricing": 5,
  "/about": 6,
  "/contact": 7,
  "/privacy": 8,
  "/terms": 9,
  "/login": 10,
  "/signup": 11,
  "/academy": 12,
  "/drills": 13,
  "/medical": 14,
  "/payments": 15,
  "/communications": 16,
};

const pageVariants = {
  initial: (direction: number) => ({
    opacity: 0,
    y: direction >= 0 ? 40 : -40,
    scale: 0.98,
  }),
  animate: {
    opacity: 1,
    y: 0,
    scale: 1,
  },
  exit: (direction: number) => ({
    opacity: 0,
    y: direction >= 0 ? -40 : 40,
    scale: 0.98,
  }),
};

export default function Layout({ children, simplifiedNav = false }: LayoutProps) {
  const location = useLocation();
  const prevIndex = routeIndex[location.pathname] ?? 0;
  const [showIntro, setShowIntro] = useState(true);
  const [videoReady, setVideoReady] = useState(false);
  const introVideoRef = useRef<HTMLVideoElement>(null);

  const handleIntroEnd = useCallback(() => {
    setShowIntro(false);
  }, []);

  // Seek video to 0:03, play, and dismiss after playback starts + 3.5s
  const introTimerRef = useRef<ReturnType<typeof setTimeout>>();

  useEffect(() => {
    if (!showIntro) return;
    const video = introVideoRef.current;
    if (!video) return;

    // Safety: dismiss after 7s no matter what
    const maxTimer = setTimeout(handleIntroEnd, 7000);

    video.currentTime = 3;
    const playPromise = video.play();
    if (playPromise) {
      playPromise
        .then(() => {
          introTimerRef.current = setTimeout(handleIntroEnd, 3500);
        })
        .catch(handleIntroEnd);
    }

    return () => {
      clearTimeout(maxTimer);
      clearTimeout(introTimerRef.current);
    };
  }, [showIntro, handleIntroEnd]);

  return (
    <div className="min-h-[100dvh] bg-[#091413] relative">
      {/* Background Effects */}
      <AtmosphericFogBackground />
      <GridOverlay />
      <RadialGlow />

      {/* Navigation */}
      {simplifiedNav ? <SimplifiedNav /> : <Navigation />}

      {/* Main Content with Page Transitions */}
      <AnimatePresence mode="wait" custom={prevIndex}>
        <motion.main
          key={location.pathname}
          custom={prevIndex}
          variants={pageVariants}
          initial="initial"
          animate="animate"
          exit="exit"
          transition={{ duration: 0.35, ease: [0.22, 1, 0.36, 1] }}
          className="relative z-10"
        >
          {children || <Outlet />}
        </motion.main>
      </AnimatePresence>

      {/* Footer */}
      <Footer />

      {/* Intro Video Overlay */}
      <AnimatePresence>
        {showIntro && (
          <motion.div
            className="fixed inset-0 z-[100] bg-[#091413] flex items-center justify-center overflow-hidden"
            initial={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.6, ease: [0.22, 1, 0.36, 1] }}
          >
            {/* Loading branding — visible until video is ready */}
            {!videoReady && (
              <div className="flex flex-col items-center gap-4">
                <img
                  src="/screenshots/images/goalstack_logo3-removebg-preview.png"
                  alt="GoalStack"
                  className="w-24 h-24 object-contain brightness-150"
                />
              </div>
            )}

            {/* Video — fades in once ready */}
            <video
              ref={introVideoRef}
              autoPlay
              muted
              playsInline
              preload="auto"
              onCanPlay={() => setVideoReady(true)}
              className={`absolute inset-0 w-full h-full object-cover transition-opacity duration-700 ${videoReady ? "opacity-100" : "opacity-0"}`}
              style={{ filter: "brightness(0.6)" }}
            >
              <source
                src="/screenshots/images/0_Soccer_Football_3840x2160 (1).mp4"
                type="video/mp4"
              />
            </video>

            {/* Modern text overlay — left-aligned, subtle white */}
            <div className="absolute left-[7%] md:left-[8%] top-[24%] z-[200] max-w-sm">
              {/* Left-to-right reveal for each line */}
              <div className="overflow-hidden">
                <motion.p
                  initial={{ x: -40, opacity: 0 }}
                  animate={videoReady ? { x: 0, opacity: 1 } : { x: -40, opacity: 0 }}
                  transition={{ duration: 1, ease: [0.22, 1, 0.36, 1] }}
                  className="text-white/70 text-sm md:text-base uppercase tracking-[0.2em] font-light"
                >
                  welcome to
                </motion.p>
              </div>
              <div className="overflow-hidden mt-1">
                <motion.h1
                  initial={{ x: -40, opacity: 0 }}
                  animate={videoReady ? { x: 0, opacity: 1 } : { x: -40, opacity: 0 }}
                  transition={{ duration: 1, delay: 0.15, ease: [0.22, 1, 0.36, 1] }}
                  className="text-white text-4xl md:text-6xl font-bold lowercase tracking-tight leading-none"
                >
                  goalhub
                </motion.h1>
              </div>
              <div className="overflow-hidden mt-3">
                <motion.p
                  initial={{ x: -40, opacity: 0 }}
                  animate={videoReady ? { x: 0, opacity: 1 } : { x: -40, opacity: 0 }}
                  transition={{ duration: 1, delay: 0.3, ease: [0.22, 1, 0.36, 1] }}
                  className="text-white/60 text-sm md:text-base font-light leading-relaxed max-w-[260px]"
                >
                  elevate every match, track every moment
                </motion.p>
              </div>
            </div>

            {/* Bottom-right text */}
            <div className="absolute right-[7%] md:right-[8%] bottom-[12%] z-10 pointer-events-none text-right">
              <p className="text-white/60 text-[10px] md:text-xs uppercase tracking-[0.15em] font-light">
                football management reimagined
              </p>
            </div>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
}

function SimplifiedNav() {
  return (
    <nav className="fixed top-0 left-0 right-0 z-50 bg-transparent">
      <div className="max-w-7xl mx-auto px-6 h-16 flex items-center">
        <a href="/" className="flex items-center gap-2 group">
          <img
            src="/screenshots/images/goalstack_logo3-removebg-preview.png"
            alt="GoalStack"
            className="w-12 h-12 object-contain group-hover:scale-110 transition-transform duration-300"
          />
        </a>
      </div>
    </nav>
  );
}
