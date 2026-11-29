import { motion } from "motion/react";
import { usePortfolio } from "../context/PortfolioContext";
import { SWISS_EASE } from "./ui/MotionPrimitives";

export default function AboutStrip() {
  const { profile } = usePortfolio();
  if (!profile.aboutPillars.length) return null;

  return (
    <section
      id="about-me"
      aria-label="About Me"
      className="bg-surface border-b-2 border-border"
    >
      <div className="swiss-container">
        <div className="grid grid-cols-1 md:grid-cols-3 divide-y-2 md:divide-y-0 md:divide-x-2 divide-border border-x-2 border-border">
          {profile.aboutPillars.map((pillar, idx) => (
            <motion.div
              key={pillar.code}
              initial={{ opacity: 0, y: 12 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true, amount: 0.2 }}
              transition={{ duration: 0.28, delay: idx * 0.06, ease: SWISS_EASE }}
              className="p-6 md:p-7"
            >
              <div className="flex items-center gap-2.5 mb-2.5">
                <span className="font-mono text-[11px] font-bold px-1.5 py-0.5 bg-primary text-on-primary">
                  {pillar.code}
                </span>
                <h2 className="font-heading text-sm font-black uppercase tracking-wider text-ink">
                  {pillar.title}
                </h2>
              </div>
              <p className="text-sm text-ink-muted leading-relaxed">
                {pillar.description}
              </p>
            </motion.div>
          ))}
        </div>
      </div>
    </section>
  );
}
