import { Component, type ReactNode } from "react";

interface Props {
  children: ReactNode;
}

interface State {
  error: Error | null;
}

export default class ErrorBoundary extends Component<Props, State> {
  state: State = { error: null };

  static getDerivedStateFromError(error: Error) {
    return { error };
  }

  render() {
    if (this.state.error) {
      return (
        <div style={{ padding: 40, background: "#091413", minHeight: "100vh", color: "#B0E4CC" }}>
          <h1 style={{ color: "#ef4444", fontSize: 24, marginBottom: 12 }}>Something went wrong</h1>
          <pre style={{ color: "#408A71", fontSize: 13, whiteSpace: "pre-wrap", fontFamily: "monospace" }}>
            {this.state.error.stack || this.state.error.message}
          </pre>
        </div>
      );
    }
    return this.props.children;
  }
}
