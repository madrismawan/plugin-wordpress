import { createRoot } from "react-dom/client";
import App from "./App";

document.addEventListener("DOMContentLoaded", () => {
  const el = document.getElementById("react-viewer-root");
  if (el) {
    const file = el.dataset.file;
    const root = createRoot(el);
    root.render(<App file={file} />);
  }
});
