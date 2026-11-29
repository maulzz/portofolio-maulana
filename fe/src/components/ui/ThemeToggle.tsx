import { FaMoon, FaSun } from "react-icons/fa6";
import { useThemeMode } from "../../context/ThemeContext";

export default function ThemeToggle() {
  const { mode, toggleMode } = useThemeMode();
  const isDark = mode === "dark";

  return (
    <button
      type="button"
      onClick={toggleMode}
      aria-label={isDark ? "Switch to light mode" : "Switch to dark mode"}
      title={isDark ? "Light Mode" : "Dark Mode"}
      className="h-9 px-2.5 border-2 border-border bg-surface text-ink shadow-neo-sm hover:bg-accent hover:text-on-accent active:translate-x-0.5 active:translate-y-0.5 active:shadow-none transition-all inline-flex items-center gap-1.5 font-mono text-[11px] font-bold uppercase"
    >
      {isDark ? <FaSun className="text-xs" /> : <FaMoon className="text-xs" />}
      <span className="hidden sm:inline">{isDark ? "Light" : "Dark"}</span>
    </button>
  );
}
