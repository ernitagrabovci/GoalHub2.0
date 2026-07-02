import { useRef } from "react";
import { motion, useInView } from "framer-motion";
import SpotlightCard from "@/components/effects/SpotlightCard";

const variants = {
  diagonal: {
    mask: "linear-gradient(to bottom right, transparent 0%, transparent 5%, black 35%, black 65%, transparent 95%, transparent 100%)",
    shadows: [
      { at: "0% 0%" },
      { at: "100% 100%" },
    ] as const,
  },
  "diagonal-alt": {
    mask: "linear-gradient(to top right, transparent 0%, transparent 5%, black 35%, black 65%, transparent 95%, transparent 100%)",
    shadows: [
      { at: "0% 100%" },
      { at: "100% 0%" },
    ] as const,
  },
  "vertical-top": {
    mask: "linear-gradient(to bottom, transparent 0%, transparent 5%, black 30%, black 100%)",
    shadows: [
      { at: "0% 0%" },
      { at: "100% 0%" },
    ] as const,
  },
  "vertical-bottom": {
    mask: "linear-gradient(to top, transparent 0%, transparent 5%, black 30%, black 100%)",
    shadows: [
      { at: "0% 100%" },
      { at: "100% 100%" },
    ] as const,
  },
  "horizontal-left": {
    mask: "linear-gradient(to right, transparent 0%, transparent 5%, black 30%, black 100%)",
    shadows: [
      { at: "0% 0%" },
      { at: "0% 100%" },
    ] as const,
  },
  "horizontal-right": {
    mask: "linear-gradient(to left, transparent 0%, transparent 5%, black 30%, black 100%)",
    shadows: [
      { at: "100% 0%" },
      { at: "100% 100%" },
    ] as const,
  },
  radial: {
    mask: "radial-gradient(ellipse 85% 75% at 50% 50%, black 25%, transparent 65%)",
    shadows: [
      { at: "0% 0%" },
      { at: "100% 100%" },
    ] as const,
  },
};

type Variant = keyof typeof variants;

interface AppScreenshotProps {
  src: string;
  alt: string;
  className?: string;
  caption?: string;
  priority?: boolean;
  variant?: Variant;
  videoSrc?: string;
  cropBottom?: number;
}

export default function AppScreenshot({
  src,
  alt,
  className = "",
  caption,
  priority = false,
  variant = "diagonal",
  videoSrc,
  cropBottom,
}: AppScreenshotProps) {
  const v = variants[variant];
  const ref = useRef(null);
  const isInView = useInView(ref, { once: false, amount: 0.2 });

  const clipStyle = cropBottom
    ? { clipPath: `inset(0 0 ${cropBottom}% 0)`, WebkitClipPath: `inset(0 0 ${cropBottom}% 0)` }
    : undefined;

  return (
    <div
      ref={ref}
      className={`relative w-full rounded-xl bg-[#091413] shadow-[0_4px_24px_rgba(0,0,0,0.25)] animate-fade-up ${className}`}
      style={clipStyle}
    >
      <SpotlightCard
        className="rounded-xl bg-transparent p-0 border-0"
        spotlightColor="rgba(176, 228, 204, 0.3)"
      >
        <div className="overflow-hidden rounded-xl">
          {videoSrc ? (
            <video
              src={videoSrc}
              autoPlay
              muted
              loop
              playsInline
              className="w-full h-full object-cover block"
              style={{
                filter: "brightness(1.02) blur(0.3px)",
                maskImage: v.mask,
                WebkitMaskImage: v.mask,
              }}
            />
          ) : (
            <img
              src={src}
              alt={alt}
              loading={priority ? "eager" : "lazy"}
              className="w-full h-full object-cover block"
              style={{
                filter: "brightness(1.02) blur(0.3px)",
                maskImage: v.mask,
                WebkitMaskImage: v.mask,
              }}
            />
          )}
        </div>

        {v.shadows.map((shadow, i) => (
          <div
            key={i}
            className="absolute inset-0 rounded-xl pointer-events-none"
            style={{
              background: `radial-gradient(ellipse 100% 80% at ${shadow.at}, rgba(9, 20, 19, 0.3) 0%, transparent 55%)`,
            }}
          />
        ))}

        {/* Soft glow overlay */}
        <div
          className="absolute inset-0 rounded-xl pointer-events-none"
          style={{
            background:
              "radial-gradient(ellipse 70% 40% at 50% 30%, rgba(176, 228, 204, 0.03) 0%, transparent 100%)",
          }}
        />

        {/* Subtle border */}
        <div className="absolute inset-0 rounded-xl border border-white/[0.04] pointer-events-none" />

        {/* Scroll reveal — full shadow on, fades when image enters view */}
        <motion.div
          className="absolute inset-0 rounded-xl pointer-events-none"
          initial={{ opacity: 1 }}
          animate={{ opacity: isInView ? 0 : 1 }}
          transition={{ duration: 0.7, ease: "easeOut" }}
          style={{ background: "rgba(9, 20, 19, 0.95)" }}
        />
      {caption && (
          <div className="px-4 py-2 border-t border-[#285A48]/20">
            <span className="text-xs text-[#408A71] font-mono">{caption}</span>
          </div>
        )}
      </SpotlightCard>
    </div>
  );
}
