import type { Metadata } from "next";
import "./globals.css";
import { Toaster } from "@/components/ui/toaster";
import { Toaster as Sonner } from "@/components/ui/sonner";

export const metadata: Metadata = {
  title: "Arhin David Kwabena - Fullstack Developer | Cloud Practitioner | Tech Mentor",
  description: "Fullstack Developer specializing in scalable web applications, cloud infrastructure optimization, and tech mentorship. Expert in React, Node.js, AWS, and modern web technologies.",
  keywords: ["fullstack developer", "web developer", "cloud practitioner", "AWS", "React", "Node.js", "tech mentor", "software engineer", "portfolio"],
  authors: [{ name: "Arhin David Kwabena" }],
  openGraph: {
    type: "website",
    url: "https://yourportfolio.com",
    title: "Arhin David Kwabena - Fullstack Developer & Cloud Practitioner",
    description: "Fullstack Developer specializing in scalable web applications, cloud infrastructure optimization, and tech mentorship.",
    images: ["/me.jpg"],
  },
  twitter: {
    card: "summary_large_image",
    title: "Arhin David Kwabena - Fullstack Developer & Cloud Practitioner",
    description: "Fullstack Developer specializing in scalable web applications, cloud infrastructure optimization, and tech mentorship.",
    images: ["/me.jpg"],
  },
  icons: {
    icon: "/niche_bright-removebg-preview.png",
  },
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="en">
      <head>
        <link rel="preload" as="image" href="/profile.jpeg" />
        <link rel="preload" as="image" href="/me.jpg" />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{
            __html: JSON.stringify({
              "@context": "https://schema.org",
              "@type": "Person",
              name: "Arhin David Kwabena",
              jobTitle: "Fullstack Developer",
              description: "Fullstack Developer, Cloud Practitioner, and Tech Mentor specializing in scalable web applications and cloud infrastructure.",
              url: "https://yourportfolio.com",
              sameAs: [
                "https://github.com/Anonymous-Roys",
                "https://www.linkedin.com/in/david-arhin-09a0a026a"
              ],
              knowsAbout: ["JavaScript", "TypeScript", "React", "Node.js", "AWS", "Cloud Computing", "Web Development"]
            })
          }}
        />
      </head>
      <body className="bg-portfolio-dark min-h-screen text-portfolio-light overflow-x-hidden">
        {children}
        <Toaster />
        <Sonner />
      </body>
    </html>
  );
}
