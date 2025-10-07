import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger } from "./components/ui/dialog";
import { Button } from "./components/ui/button";

export default function FileViewer({ file }) {
  const filename = file ? file.split("/").pop() : "Unknown file";

  if (!file) return <p>No file provided.</p>;

  return (
    <div className="p-4 border rounded">
      <h2 className="text-xl font-bold mb-2">React File Viewer</h2>

      <Dialog>
        <DialogTrigger asChild>
          <Button variant="link">{filename}</Button>
        </DialogTrigger>

        <DialogContent className="max-w-4xl">
          <DialogHeader>
            <DialogTitle>{filename}</DialogTitle>
          </DialogHeader>

          {file.endsWith(".pdf") ? (
            <iframe src={file} title={filename} className="w-full h-[80vh] border rounded"></iframe>
          ) : (
            <img src={file} alt={filename} className="max-h-[80vh] mx-auto rounded border" />
          )}
        </DialogContent>
      </Dialog>
    </div>
  );
}
