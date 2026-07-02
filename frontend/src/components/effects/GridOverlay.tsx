export default function GridOverlay() {
  return (
    <div
      className="fixed inset-0 z-[1] pointer-events-none"
      style={{
        backgroundImage: `
          linear-gradient(rgba(176,228,204,0.05) 1px, transparent 1px),
          linear-gradient(90deg, rgba(176,228,204,0.05) 1px, transparent 1px)
        `,
        backgroundSize: "40px 40px",
        animation: "grid-drift 8s linear infinite",
      }}
    />
  );
}
