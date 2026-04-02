import type { Metadata, Viewport } from "next";
import { Orbitron, Space_Grotesk, Plus_Jakarta_Sans, JetBrains_Mono } from "next/font/google";
import "./globals.css";
import { ThemeProvider } from "@/lib/providers/ThemeProvider";
import { QueryProvider } from "@/lib/providers/QueryProvider";
// import { SocketProvider } from "@/lib/providers/SocketProvider";

const orbitron = Orbitron({
  variable: "--font-orbitron",
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800", "900"],
});

const spaceGrotesk = Space_Grotesk({
  variable: "--font-space-grotesk",
  subsets: ["latin"],
  weight: ["300", "400", "500", "600", "700"],
});

const plusJakartaSans = Plus_Jakarta_Sans({
  variable: "--font-plus-jakarta",
  subsets: ["latin"],
  weight: ["200", "300", "400", "500", "600", "700", "800"],
});

const jetBrainsMono = JetBrains_Mono({
  variable: "--font-jetbrains-mono",
  subsets: ["latin"],
  weight: ["100", "200", "300", "400", "500", "600", "700", "800"],
});

export const metadata: Metadata = {
  title: {
    default: "KOSTIFY Premium | Luxury Living Experience",
    template: "%s | KOSTIFY Premium",
  },
  description: "Experience luxury living with KOSTIFY. Discover premium kost with world-class amenities and futuristic management.",
  keywords: ["kost", "luxury kost", "premium rentals", "kostify", "futuristic living"],
  manifest: "/manifest.json",
  appleWebApp: {
    capable: true,
    statusBarStyle: "default",
    title: "KOSTIFY",
  },
};

export const viewport: Viewport = {
  themeColor: "#FF6B35",
  width: "device-width",
  initialScale: 1,
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html
      lang="en"
      suppressHydrationWarning
      className={`${orbitron.variable} ${spaceGrotesk.variable} ${plusJakartaSans.variable} ${jetBrainsMono.variable} dark antialiased`}
    >
      <body className="min-h-screen bg-background font-body text-foreground selection:bg-primary/30 selection:text-primary">
        <QueryProvider>
          <ThemeProvider attribute="class" defaultTheme="dark" enableSystem={false}>
            {/* <SocketProvider> */}
              {children}
            {/* </SocketProvider> */}
          </ThemeProvider>
        </QueryProvider>
      </body>
    </html>
  );
}
