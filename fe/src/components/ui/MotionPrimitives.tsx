import type { ReactNode } from "react";
import { motion } from "motion/react";

// eslint-disable-next-line react-refresh/only-export-components
export const SWISS_EASE = [0.22, 1, 0.36, 1] as const;

interface RevealProps {
  children: ReactNode;
  className?: string;
  delay?: number;
  y?: number;
}

/**
 * Scroll-triggered entrance animation tuned for Swiss + Neo-Brutalist precision.
 */
export function Reveal({
  children,
  className,
  delay = 0,
  y = 14,
}: RevealProps) {
  return (
    <motion.div
      initial={{ opacity: 0, y }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true, amount: 0.12 }}
      transition={{ duration: 0.32, delay, ease: SWISS_EASE }}
      className={className}
    >
      {children}
    </motion.div>
  );
}
