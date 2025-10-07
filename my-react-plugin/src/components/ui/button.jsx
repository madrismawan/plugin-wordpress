import { cn } from "../../lib/utils";

export function Button({ className, variant = "default", ...props }) {
  const variants = {
    default: "bg-blue-600 text-white hover:bg-blue-700",
    link: "text-blue-600 underline hover:text-blue-700 bg-transparent",
  };

  return (
    <button
      className={cn(
        "inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 ",
        variants[variant],
        className
      )}
      {...props}
    />
  );
}
