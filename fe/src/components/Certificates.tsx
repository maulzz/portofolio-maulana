import { useEffect, useState } from "react";
import { AnimatePresence, motion } from "motion/react";
import {
  FaArrowUpRightFromSquare,
  FaChevronDown,
  FaChevronUp,
  FaEye,
  FaXmark,
} from "react-icons/fa6";
import SectionHeader from "./ui/SectionHeader";
import { SWISS_EASE } from "./ui/MotionPrimitives";
import { usePortfolio } from "../context/PortfolioContext";
import type { CertificateCategory, CertificateItem } from "../types/certificate";

const INITIAL_LIMIT = 6;

type FilterTab = "all" | CertificateCategory;

const CATEGORY_LABELS: Record<string, string> = {
  technical: "Technical",
  competition: "Competition & Program",
  activity: "Activity",
};

function CertificatesSkeleton() {
  return (
    <div
      className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
      aria-busy="true"
    >
      {[0, 1, 2].map((idx) => (
        <div
          key={idx}
          className="neo-card p-6 flex flex-col justify-between gap-6 animate-pulse"
        >
          <div className="space-y-4">
            <div className="flex items-center justify-between">
              <div className="h-5 w-28 bg-surface-muted" />
              <div className="h-5 w-14 bg-surface-muted" />
            </div>
            <div className="h-6 w-4/5 bg-surface-muted" />
            <div className="h-4 w-1/2 bg-surface-muted" />
          </div>
          <div className="pt-4 border-t border-border-subtle flex gap-2">
            <div className="h-8 w-32 bg-surface-muted" />
          </div>
        </div>
      ))}
    </div>
  );
}

export default function Certificates() {
  const { certificates, status } = usePortfolio();
  const [activeTab, setActiveTab] = useState<FilterTab>("all");
  const [showAll, setShowAll] = useState(false);
  const [previewCert, setPreviewCert] = useState<CertificateItem | null>(null);

  const showSkeleton =
    status.certificates.loading || status.certificates.disconnected;

  useEffect(() => {
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape") setPreviewCert(null);
    };
    if (previewCert) {
      window.addEventListener("keydown", onKeyDown);
    }
    return () => window.removeEventListener("keydown", onKeyDown);
  }, [previewCert]);

  const tabs: { key: FilterTab; label: string; count: number }[] = [
    { key: "all", label: "All", count: certificates.length },
    {
      key: "technical",
      label: "Technical",
      count: certificates.filter((c) => c.category === "technical").length,
    },
    {
      key: "competition",
      label: "Competition & Program",
      count: certificates.filter((c) => c.category === "competition").length,
    },
    {
      key: "activity",
      label: "Activity",
      count: certificates.filter((c) => c.category === "activity").length,
    },
  ];

  const filteredItems =
    activeTab === "all"
      ? certificates
      : certificates.filter((item) => item.category === activeTab);

  const displayedItems = showAll
    ? filteredItems
    : filteredItems.slice(0, INITIAL_LIMIT);

  const remainingCount = filteredItems.length - INITIAL_LIMIT;

  const handleTabChange = (tab: FilterTab) => {
    setActiveTab(tab);
    setShowAll(false);
  };

  return (
    <section
      id="certificates"
      className="py-20 md:py-24 bg-canvas border-b-2 border-border"
    >
      <div className="swiss-container">
        <SectionHeader
          index="04"
          title="Certificates & Credentials"
          subtitle="Sertifikasi, Kompetisi & Kegiatan"
          rightMeta={
            showSkeleton ? "SYNCING..." : `${certificates.length} CREDENTIALS`
          }
        />

        {showSkeleton ? (
          <CertificatesSkeleton />
        ) : certificates.length === 0 ? (
          <div className="neo-card p-8 text-center">
            <p className="font-mono text-sm text-ink-muted">
              Belum ada sertifikat yang dipublikasikan.
            </p>
          </div>
        ) : (
          <>
            {/* Filter Tabs */}
            <div
              role="tablist"
              aria-label="Filter certificates"
              className="flex flex-wrap gap-2.5 mb-8"
            >
              {tabs.map((tab) => {
                const isActive = activeTab === tab.key;
                return (
                  <button
                    key={tab.key}
                    role="tab"
                    aria-selected={isActive}
                    onClick={() => handleTabChange(tab.key)}
                    className={`font-mono text-xs font-bold uppercase tracking-wider px-4 py-2.5 border-2 border-border transition-all flex items-center gap-2 ${
                      isActive
                        ? "bg-primary text-on-primary shadow-neo-sm"
                        : "bg-surface text-ink hover:bg-accent hover:text-on-accent"
                    }`}
                  >
                    <span>{tab.label}</span>
                    <span
                      className={`px-1.5 py-0.5 text-[10px] border ${
                        isActive
                          ? "bg-surface text-ink border-border"
                          : "bg-surface-muted text-ink-muted border-border-subtle"
                      }`}
                    >
                      {tab.count}
                    </span>
                  </button>
                );
              })}
            </div>

            {/* 3-Column Swiss Certificate Cards */}
            <AnimatePresence mode="wait">
              <motion.div
                key={activeTab}
                initial={{ opacity: 0, y: 10 }}
                animate={{ opacity: 1, y: 0 }}
                exit={{ opacity: 0, y: -6 }}
                transition={{ duration: 0.22, ease: SWISS_EASE }}
                className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
              >
                {displayedItems.map((cert) => (
                  <article
                  key={cert.id}
                  className="neo-card p-6 flex flex-col justify-between hover:shadow-neo-lg transition-shadow"
                >
                  <div>
                    <div className="flex items-center justify-between gap-2 mb-4">
                      <span className="font-mono text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 bg-primary-soft text-primary-dark border border-primary/30">
                        {CATEGORY_LABELS[cert.category] ?? cert.category}
                      </span>
                      <span className="font-mono text-xs font-bold px-2 py-0.5 bg-ink text-surface">
                        {cert.issuedYear}
                      </span>
                    </div>

                    <h3 className="font-heading text-lg md:text-xl font-black text-ink leading-snug mb-2">
                      {cert.title}
                    </h3>

                    <p className="font-mono text-xs font-bold text-ink-muted mb-3">
                      {cert.issuer}
                    </p>

                    {cert.credentialId && (
                      <p className="font-mono text-[11px] text-ink-muted bg-surface-muted border border-border-subtle px-2.5 py-1 inline-block mb-4">
                        ID: {cert.credentialId}
                      </p>
                    )}
                  </div>

                  <div className="pt-4 mt-2 border-t border-border-subtle flex flex-wrap items-center gap-2.5">
                    {cert.fileUrl && (
                      <button
                        type="button"
                        onClick={() => setPreviewCert(cert)}
                        className="font-mono text-xs font-bold uppercase tracking-wider px-3 py-2 border-2 border-border bg-surface text-ink shadow-neo-sm hover:bg-accent hover:text-on-accent transition-all inline-flex items-center gap-1.5"
                      >
                        <FaEye className="text-xs" /> Lihat Sertifikat
                      </button>
                    )}

                    {cert.credentialUrl && (
                      <a
                        href={cert.credentialUrl}
                        target="_blank"
                        rel="noreferrer"
                        className="font-mono text-xs font-bold uppercase tracking-wider px-3 py-2 border-2 border-border bg-primary text-on-primary shadow-neo-sm hover:opacity-90 transition-all inline-flex items-center gap-1.5"
                      >
                        Verify <FaArrowUpRightFromSquare className="text-[11px]" />
                      </a>
                    )}
                  </div>
                </article>
                ))}
              </motion.div>
            </AnimatePresence>

            {filteredItems.length > INITIAL_LIMIT && (
              <div className="mt-10 flex justify-center">
                <button
                  onClick={() => setShowAll(!showAll)}
                  className="neo-btn bg-surface text-ink hover:bg-accent hover:text-on-accent"
                >
                  {showAll ? (
                    <>
                      Tampilkan Lebih Sedikit{" "}
                      <FaChevronUp className="text-xs" />
                    </>
                  ) : (
                    <>
                      Lihat {remainingCount} Sertifikat Lainnya{" "}
                      <FaChevronDown className="text-xs" />
                    </>
                  )}
                </button>
              </div>
            )}
          </>
        )}
      </div>

      {/* Neo-Brutalist Certificate Lightbox */}
      <AnimatePresence>
        {previewCert && previewCert.fileUrl && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.18 }}
            className="fixed inset-0 z-50 bg-ink/80 backdrop-blur-sm flex items-center justify-center p-4 md:p-8"
            onClick={() => setPreviewCert(null)}
          >
            <motion.div
              initial={{ opacity: 0, scale: 0.96, y: 8 }}
              animate={{ opacity: 1, scale: 1, y: 0 }}
              exit={{ opacity: 0, scale: 0.96, y: 8 }}
              transition={{ duration: 0.2, ease: SWISS_EASE }}
              className="w-full max-w-4xl bg-surface border-2 border-border shadow-neo-lg"
              onClick={(e) => e.stopPropagation()}
            >
              <div className="h-12 bg-gradient-primary text-on-primary border-b-2 border-border px-4 flex items-center justify-between gap-3">
                <span className="font-mono text-xs font-bold truncate">
                  {previewCert.title.toUpperCase()} — {previewCert.issuer}
                </span>
                <button
                  onClick={() => setPreviewCert(null)}
                  aria-label="Close certificate preview"
                  className="w-7 h-7 bg-surface text-ink border border-border flex items-center justify-center hover:bg-accent flex-shrink-0"
                >
                  <FaXmark className="text-sm" />
                </button>
              </div>
              <div className="bg-surface-muted max-h-[80vh] overflow-auto flex items-center justify-center p-4">
                <img
                  src={previewCert.fileUrl}
                  alt={previewCert.title}
                  className="max-h-[74vh] w-auto object-contain border border-border"
                />
              </div>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </section>
  );
}
