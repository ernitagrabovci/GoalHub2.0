import { useRef, useState, useCallback, useEffect } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { X, Shield, ClipboardList, User, Eye, Wallet, Maximize2 } from "lucide-react";

interface DemoOverlayProps {
  isOpen: boolean;
  onClose: () => void;
  lang: "sq" | "en";
}

const demoRoles = [
  {
    id: "admin",
    label: { sq: "Administratori", en: "Administrator" },
    tagline: { sq: "Kontroll i plotë i klubit", en: "Full club control" },
    video: "/screenshots/images/admin.mp4",
    icon: Shield,
    dotColor: "#B0E4CC",
  },
  {
    id: "trainer",
    label: { sq: "Trajneri", en: "Head Coach" },
    tagline: { sq: "Taktika dhe stërvitje", en: "Tactics & training" },
    video: "/screenshots/images/trainer.mp4",
    icon: ClipboardList,
    dotColor: "#60A5FA",
  },
  {
    id: "player",
    label: { sq: "Lojtari", en: "Player" },
    tagline: { sq: "Statistikat e tua", en: "Your performance" },
    video: "/screenshots/images/player.mp4",
    icon: User,
    dotColor: "#FBBF24",
  },
  {
    id: "parent",
    label: { sq: "Prindi", en: "Parent" },
    tagline: { sq: "Qëndro i lidhur", en: "Stay connected" },
    video: "/screenshots/images/parent.mp4",
    icon: Eye,
    dotColor: "#A78BFA",
  },
  {
    id: "finance",
    label: { sq: "Financieri", en: "Financial Manager" },
    tagline: { sq: "Pasqyra financiare", en: "Financial overview" },
    video: "/screenshots/images/finance.mp4",
    icon: Wallet,
    dotColor: "#F87171",
  },
];

function VideoCard({
  role,
  lang,
  index,
  onSelect,
}: {
  role: typeof demoRoles[0];
  lang: "sq" | "en";
  index: number;
  onSelect: (role: typeof demoRoles[0]) => void;
}) {
  const videoRef = useRef<HTMLVideoElement>(null);
  const [isHovered, setIsHovered] = useState(false);
  const [isLoaded, setIsLoaded] = useState(false);
  const Icon = role.icon;

  const handleMouseEnter = useCallback(() => {
    setIsHovered(true);
    if (videoRef.current) {
      videoRef.current.muted = true;
      videoRef.current.currentTime = 0;
      videoRef.current.play().catch(() => {});
    }
  }, []);

  const handleMouseLeave = useCallback(() => {
    setIsHovered(false);
    if (videoRef.current) {
      videoRef.current.pause();
      videoRef.current.currentTime = 0;
    }
  }, []);

  const handleClick = useCallback(() => {
    onSelect(role);
  }, [onSelect, role]);

  return (
    <motion.div
      initial={{ opacity: 0, y: 24 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{
        duration: 0.45,
        delay: 0.08 + index * 0.07,
        ease: [0.22, 1, 0.36, 1],
      }}
      onMouseEnter={handleMouseEnter}
      onMouseLeave={handleMouseLeave}
      onClick={handleClick}
      className="relative group cursor-pointer rounded-xl overflow-hidden border border-[#285A48] hover:border-[#408A71] transition-all duration-500 hover:shadow-xl hover:shadow-[#408A71]/10 hover:scale-[1.02] bg-[#0D1F1C]"
    >
      {/* Video */}
      <div className="aspect-[4/3] relative overflow-hidden bg-[#091413]">
        <video
          ref={videoRef}
          muted
          loop
          playsInline
          preload="metadata"
          className={`w-full h-full object-cover transition-all duration-700 ${
            isHovered ? "scale-105" : "scale-100"
          }`}
          onLoadedData={() => setIsLoaded(true)}
        >
          <source src={role.video} type="video/mp4" />
        </video>

        {/* Loading spinner */}
        {!isLoaded && (
          <div className="absolute inset-0 flex items-center justify-center">
            <div className="w-7 h-7 border-2 border-[#285A48] border-t-[#408A71] rounded-full animate-spin" />
          </div>
        )}

        {/* Gradient fade at bottom */}
        <div className="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-[#091413] via-[#091413]/50 to-transparent" />

        {/* Central icon — visible on idle, fades on hover */}
        <div
          className={`absolute inset-0 flex items-center justify-center transition-all duration-300 ${
            isHovered ? "opacity-0 scale-90" : "opacity-100 scale-100"
          }`}
        >
          <div className="w-14 h-14 rounded-full bg-[#B0E4CC]/10 border border-[#B0E4CC]/20 backdrop-blur-sm flex items-center justify-center">
            <Icon className="w-6 h-6 text-[#B0E4CC]" />
          </div>
        </div>

        {/* Role label */}
        <div className="absolute bottom-0 inset-x-0 p-4 z-10">
          <div className="flex items-center gap-2 mb-0.5">
            <span
              className="w-1.5 h-1.5 rounded-full flex-shrink-0"
              style={{ backgroundColor: role.dotColor }}
            />
            <span className="text-sm font-semibold text-[#B0E4CC] lowercase">
              {role.label[lang]}
            </span>
          </div>
          <p className="text-xs text-[#408A71] lowercase pl-3.5">
            {role.tagline[lang]}
          </p>
        </div>

        {/* Click to expand hint */}
        <div className="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
          <span className="text-[10px] uppercase tracking-wider text-[#B0E4CC]/70 bg-[#091413]/60 px-2 py-1 rounded-full border border-[#285A48] flex items-center gap-1">
            <Maximize2 className="w-2.5 h-2.5" />
            {lang === "sq" ? "kliko" : "click"}
          </span>
        </div>
      </div>
    </motion.div>
  );
}

function FullscreenPlayer({
  role,
  lang,
  onClose,
}: {
  role: typeof demoRoles[0];
  lang: "sq" | "en";
  onClose: () => void;
}) {
  const videoRef = useRef<HTMLVideoElement>(null);
  const [isPlaying, setIsPlaying] = useState(false);
  const Icon = role.icon;

  // Auto-play when opened
  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;
    video.muted = false;
    video.play().catch(() => {
      video.muted = true;
      video.play().catch(() => {});
    });
    setIsPlaying(true);
  }, []);

  // Close on Escape
  useEffect(() => {
    const handleKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") onClose();
    };
    window.addEventListener("keydown", handleKey);
    return () => window.removeEventListener("keydown", handleKey);
  }, [onClose]);

  const togglePlay = useCallback(() => {
    const video = videoRef.current;
    if (!video) return;
    if (video.paused) {
      video.play().catch(() => {});
      setIsPlaying(true);
    } else {
      video.pause();
      setIsPlaying(false);
    }
  }, []);

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      transition={{ duration: 0.25, ease: [0.22, 1, 0.36, 1] }}
      className="fixed inset-0 z-[95] bg-black/95 flex items-center justify-center"
      onClick={onClose}
    >
      {/* Close button */}
      <button
        onClick={onClose}
        className="absolute top-4 right-4 md:top-8 md:right-8 z-10 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-all duration-200 group"
        aria-label="Close"
      >
        <X className="w-5 h-5 text-white group-hover:scale-110 transition-transform" />
      </button>

      {/* Content */}
      <motion.div
        initial={{ opacity: 0, scale: 0.95 }}
        animate={{ opacity: 1, scale: 1 }}
        exit={{ opacity: 0, scale: 0.95 }}
        transition={{ duration: 0.3, delay: 0.1, ease: [0.22, 1, 0.36, 1] }}
        onClick={(e) => e.stopPropagation()}
        className="relative w-full max-w-6xl mx-auto px-4 md:px-8"
      >
        {/* Role header */}
        <div className="flex items-center gap-3 mb-4 md:mb-6">
          <div
            className="w-10 h-10 rounded-full flex items-center justify-center"
            style={{ backgroundColor: `${role.dotColor}20`, borderColor: role.dotColor }}
          >
            <Icon className="w-5 h-5" style={{ color: role.dotColor }} />
          </div>
          <div>
            <h2 className="text-xl md:text-2xl font-bold text-white lowercase">
              {role.label[lang]}
            </h2>
            <p className="text-sm text-white/60 lowercase">{role.tagline[lang]}</p>
          </div>
        </div>

        {/* Video player */}
        <div
          className="relative rounded-2xl overflow-hidden bg-black shadow-2xl shadow-black/60 cursor-pointer group"
          onClick={togglePlay}
        >
          <video
            ref={videoRef}
            muted={false}
            loop
            playsInline
            className="w-full max-h-[70vh] object-contain"
            onEnded={() => setIsPlaying(false)}
          >
            <source src={role.video} type="video/mp4" />
          </video>

          {/* Play/pause overlay */}
          <div
            className={`absolute inset-0 flex items-center justify-center transition-opacity duration-300 ${
              isPlaying ? "opacity-0 group-hover:opacity-100" : "opacity-100"
            }`}
          >
            <div className="w-20 h-20 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center group-hover:bg-white/20 transition-colors">
              {isPlaying ? (
                <div className="flex items-center gap-1.5">
                  <span className="w-1 h-6 bg-white rounded-full" />
                  <span className="w-1 h-6 bg-white rounded-full" />
                </div>
              ) : (
                <div className="w-0 h-0 border-t-[14px] border-b-[14px] border-l-[24px] border-transparent border-l-white ml-2" />
              )}
            </div>
          </div>

          {/* Bottom gradient with controls hint */}
          <div className="absolute bottom-0 inset-x-0 h-20 bg-gradient-to-t from-black/60 to-transparent" />
          <p className="absolute bottom-4 left-6 text-xs text-white/40">
            {lang === "sq" ? "kliko për të ndaluar/vazhduar" : "click to pause/play"}
          </p>
        </div>
      </motion.div>
    </motion.div>
  );
}

export default function DemoOverlay({ isOpen, onClose, lang }: DemoOverlayProps) {
  const [selectedRole, setSelectedRole] = useState<typeof demoRoles[0] | null>(null);

  // Close on Escape
  useEffect(() => {
    if (!isOpen) return;
    const handleKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        if (selectedRole) {
          setSelectedRole(null);
        } else {
          onClose();
        }
      }
    };
    window.addEventListener("keydown", handleKey);
    return () => window.removeEventListener("keydown", handleKey);
  }, [isOpen, onClose, selectedRole]);

  // Lock body scroll
  useEffect(() => {
    if (isOpen) {
      document.body.style.overflow = "hidden";
    }
    return () => {
      document.body.style.overflow = "";
    };
  }, [isOpen]);

  const handleRoleSelect = useCallback((role: typeof demoRoles[0]) => {
    setSelectedRole(role);
  }, []);

  const handleFullscreenClose = useCallback(() => {
    setSelectedRole(null);
  }, []);

  return (
    <>
      {/* Grid overlay */}
      <AnimatePresence>
        {isOpen && !selectedRole && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.3, ease: [0.22, 1, 0.36, 1] }}
            className="fixed inset-0 z-[90] flex items-center justify-center"
            onClick={onClose}
          >
            {/* Backdrop */}
            <div className="absolute inset-0 bg-[#091413]/95 backdrop-blur-2xl" />

            {/* Content */}
            <motion.div
              initial={{ opacity: 0, y: 30, scale: 0.97 }}
              animate={{ opacity: 1, y: 0, scale: 1 }}
              exit={{ opacity: 0, y: 30, scale: 0.97 }}
              transition={{
                duration: 0.4,
                delay: 0.08,
                ease: [0.22, 1, 0.36, 1],
              }}
              onClick={(e) => e.stopPropagation()}
              className="relative w-full max-w-7xl mx-auto px-6 py-12 md:py-16 max-h-screen overflow-y-auto"
            >
              {/* Close button */}
              <button
                onClick={onClose}
                className="absolute top-4 right-4 md:top-8 md:right-8 z-10 w-10 h-10 rounded-full bg-[#285A48]/50 hover:bg-[#408A71] flex items-center justify-center transition-all duration-200 group"
                aria-label={lang === "sq" ? "Mbyll" : "Close"}
              >
                <X className="w-4 h-4 text-[#B0E4CC] group-hover:scale-110 transition-transform" />
              </button>

              {/* Header */}
              <div className="text-center mb-10 md:mb-12">
                <div className="inline-flex items-center gap-2 bg-[#091413] border border-[#285A48] rounded-full px-4 py-1.5 mb-4">
                  <div className="w-2 h-2 rounded-full bg-[#B0E4CC] animate-pulse" />
                  <span className="text-[10px] uppercase tracking-widest text-[#408A71]">
                    {lang === "sq" ? "demo interaktive" : "interactive demo"}
                  </span>
                </div>
                <h2 className="text-3xl md:text-5xl font-bold text-[#B0E4CC] lowercase">
                  {lang === "sq"
                    ? "shiko goalhub në veprim"
                    : "see goalhub in action"}
                </h2>
                <p className="text-sm text-[#408A71] mt-3 max-w-md mx-auto">
                  {lang === "sq"
                    ? "kliko një rol për të parë demo-n në ekran të plotë"
                    : "click a role to watch the demo in full screen"}
                </p>
              </div>

              {/* Video cards grid */}
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 md:gap-5">
                {demoRoles.map((role, i) => (
                  <VideoCard
                    key={role.id}
                    role={role}
                    lang={lang}
                    index={i}
                    onSelect={handleRoleSelect}
                  />
                ))}
              </div>

              {/* Bottom hint */}
              <motion.p
                initial={{ opacity: 0 }}
                animate={{ opacity: 1 }}
                transition={{ delay: 0.6, duration: 0.4 }}
                className="text-center text-[10px] uppercase tracking-widest text-[#285A48] mt-8"
              >
                {lang === "sq"
                  ? "shtyp ESC për të mbyllur"
                  : "press ESC to close"}
              </motion.p>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>

      {/* Fullscreen player */}
      <AnimatePresence>
        {selectedRole && (
          <FullscreenPlayer
            role={selectedRole}
            lang={lang}
            onClose={handleFullscreenClose}
          />
        )}
      </AnimatePresence>
    </>
  );
}
