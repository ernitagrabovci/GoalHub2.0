import { motion, type Variant } from "framer-motion";
import type { ReactNode } from "react";

type AnimationVariant = "fadeIn" | "slideUp" | "slideDown" | "slideLeft" | "slideRight" | "scaleIn" | "zoomIn";

interface AnimatedSectionProps {
  children: ReactNode;
  className?: string;
  delay?: number;
  variant?: AnimationVariant;
  duration?: number;
  once?: boolean;
}

const variantConfig: Record<AnimationVariant, { initial: Record<string, number | string>; whileInView: Record<string, number | string> }> = {
  fadeIn: {
    initial: { opacity: 0 },
    whileInView: { opacity: 1 },
  },
  slideUp: {
    initial: { opacity: 0, y: 30 },
    whileInView: { opacity: 1, y: 0 },
  },
  slideDown: {
    initial: { opacity: 0, y: -30 },
    whileInView: { opacity: 1, y: 0 },
  },
  slideLeft: {
    initial: { opacity: 0, x: 30 },
    whileInView: { opacity: 1, x: 0 },
  },
  slideRight: {
    initial: { opacity: 0, x: -30 },
    whileInView: { opacity: 1, x: 0 },
  },
  scaleIn: {
    initial: { opacity: 0, scale: 0.9 },
    whileInView: { opacity: 1, scale: 1 },
  },
  zoomIn: {
    initial: { opacity: 0, scale: 0.75 },
    whileInView: { opacity: 1, scale: 1 },
  },
};

export default function AnimatedSection({
  children,
  className = "",
  delay = 0,
  variant = "slideUp",
  duration = 0.6,
  once = true,
}: AnimatedSectionProps) {
  const config = variantConfig[variant];

  return (
    <motion.div
      className={className}
      initial={config.initial}
      whileInView={config.whileInView}
      viewport={{ once, margin: "-50px" }}
      transition={{ duration, delay, ease: [0.22, 1, 0.36, 1] }}
    >
      {children}
    </motion.div>
  );
}

/* ─── Stagger container — animates children in sequence ─── */
export function AnimatedStagger({
  children,
  className = "",
  staggerDelay = 0.1,
  variant = "slideUp",
  once = true,
}: {
  children: ReactNode;
  className?: string;
  staggerDelay?: number;
  variant?: AnimationVariant;
  once?: boolean;
}) {
  const config = variantConfig[variant];

  return (
    <motion.div
      className={className}
      initial="hidden"
      whileInView="visible"
      viewport={{ once, margin: "-50px" }}
      variants={{
        hidden: {},
        visible: {
          transition: { staggerChildren: staggerDelay },
        },
      }}
    >
      {children}
    </motion.div>
  );
}

/* ─── Individual stagger child ─── */
export function AnimatedItem({
  children,
  className = "",
  variant = "slideUp",
}: {
  children: ReactNode;
  className?: string;
  variant?: AnimationVariant;
}) {
  const config = variantConfig[variant];

  return (
    <motion.div
      className={className}
      variants={{
        hidden: config.initial,
        visible: config.whileInView,
      }}
      transition={{ duration: 0.6, ease: [0.22, 1, 0.36, 1] }}
    >
      {children}
    </motion.div>
  );
}

/* ─── Hover-scale wrapper for cards ─── */
export function CardMotion({
  children,
  className = "",
  scale = 1.02,
}: {
  children: ReactNode;
  className?: string;
  scale?: number;
}) {
  return (
    <motion.div
      className={className}
      whileHover={{ scale, y: -4 }}
      transition={{ duration: 0.25, ease: "easeOut" }}
    >
      {children}
    </motion.div>
  );
}
