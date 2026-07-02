export default function RadialGlow() {
  return (
    <div
      className="fixed top-0 left-1/2 -translate-x-1/2 w-screen h-[60vh] pointer-events-none z-0"
      style={{
        background:
          "radial-gradient(ellipse at top center, rgba(40,90,72,0.4) 0%, transparent 70%)",
        filter: "blur(60px)",
      }}
    />
  );
}
