import * as React from "react";
import { TiltedGridHero } from "@/components/ui/tilted-grid-hero";

// Client Product Imagery for Smartvard by 178 Smartcare Singapore
const SMARTCARE_IMAGES = [
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/06/gray-matte-001-1-scaled.png",
    alt: "Smartvard Helios Flagship Smart Laundry System - Space Gray",
    title: "Smartvard Helios",
    badge: "50kg Capacity · Double-Scissor",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/06/white-matte-007-scaled.png",
    alt: "Smartvard Helios Flagship Smart Laundry System - Pearl White",
    title: "Smartvard Helios",
    badge: "6 Fans & 6 PTC Heaters",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/HexaGale-Matte-Black-scaled.png",
    alt: "Smartvard HexaGale Smart Drying System - Matte Black",
    title: "Smartvard HexaGale",
    badge: "40kg Capacity · 8m/s Wind",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/X6RO-BlackWhite.png",
    alt: "Smartvard X6 Pro Smart Laundry Drying System Duo",
    title: "Smartvard X6 Pro Duo",
    badge: "Obstacle Auto-Stop",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/x6-Black-1920-by-1080.png",
    alt: "Smartvard X6 Series Automated Drying System",
    title: "Smartvard X6 Series",
    badge: "9cm Ultra-Slim Fit",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/6-fan-3-shot-scaled.png",
    alt: "Smartvard 6-Fan 3-Shot Convection Airflow Technology",
    title: "6-Fan 3-Shot Tech",
    badge: "8 m/s Wind Velocity",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/heater2189-scaled.png",
    alt: "Smartvard 60C PTC Fast Heating Elements",
    title: "60°C PTC Heaters",
    badge: "Rain or Shine Fast Drying",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/ion-halo-scaled.png",
    alt: "Smartvard IonHalo Plasma Sanitization Technology",
    title: "IonHalo & DustHalo",
    badge: "99.9% Mite & Bacteria Removal",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/app-and-remote-smartvard-scaled.png",
    alt: "Smartvard Smart App and Voice Control Ecosystem",
    title: "Smart App & Voice",
    badge: "Wireless Remote + Mobile App",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/white001-scaled.png",
    alt: "Smartvard Extended Pearl White Ceiling Rack",
    title: "Smartvard Extended",
    badge: "2.4m Telescopic Poles",
  },
  {
    src: "https://178smartcare.sg/wp-content/uploads/2026/10/gray003001-scaled.png",
    alt: "Smartvard Extended Space Gray Ceiling Rack",
    title: "Smartvard Extended",
    badge: "Heavy Quilt & Blanket Bars",
  },
];

export default function SmartcareTiltedHeroDemo() {
  return (
    <TiltedGridHero
      images={SMARTCARE_IMAGES}
      speed={4}
      curve={75}
      tileHeight={30}
      aspectRatio={16 / 9}
      gap={8}
      axis={52}
      className="relative min-h-[640px] w-full overflow-hidden bg-[#050508] text-white"
    >
      <div className="relative z-10 flex min-h-[640px] flex-col items-center justify-between px-6 py-14 text-center">
        {/* Top Header & Headline */}
        <div className="mx-auto flex max-w-4xl flex-col items-center">
          <div className="mb-4 inline-flex items-center gap-2 rounded-full border border-blue-500/30 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-blue-300 shadow-[0_0_20px_rgba(41,151,255,0.2)]">
            <span className="text-yellow-400">★</span>
            <span>Singapore's #1 Automated Laundry System</span>
            <span className="h-1 w-1 rounded-full bg-blue-400" />
            <span className="text-blue-400">Flagship Series</span>
          </div>

          <h1 className="text-balance text-4xl font-bold tracking-tight text-white sm:text-6xl sm:leading-tight">
            Automated Laundry.
            <br />
            <span className="bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
              Engineered for Singapore Homes.
            </span>
          </h1>

          <p className="mx-auto mt-4 max-w-2xl text-balance text-sm leading-relaxed text-zinc-400 sm:text-base">
            Ceiling drying racks engineered with 6 fans, 60°C PTC rapid heat drying,
            IonHalo plasma sterilization, and Smart App control. Fast, effortless indoor
            drying — rain or shine.
          </p>
        </div>

        {/* Bottom CTA Row & Trust Indicators */}
        <div className="mt-8 flex w-full max-w-2xl flex-col items-center gap-4">
          <div className="flex flex-wrap items-center justify-center gap-3">
            <a
              href="https://178smartcare.sg/shop"
              className="inline-flex items-center gap-2 rounded-full bg-blue-600 px-7 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 transition hover:bg-blue-500 hover:shadow-blue-500/50"
            >
              Shop All Models &rarr;
            </a>
            <a
              href="https://178smartcare.sg/free-on-site-measurement"
              className="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/10"
            >
              Book Free On-Site Measurement
            </a>
          </div>

          <div className="mt-2 flex flex-wrap items-center justify-center gap-6 border-t border-white/10 pt-4 text-xs text-zinc-400">
            <span>⚡ Ready in 7 Days</span>
            <span>🛡️ Up to 5-Year Warranty</span>
            <span>⭐ 4.9/5 Rating (850+ Homes)</span>
            <span>📍 Kaki Bukit Showroom</span>
          </div>
        </div>
      </div>
    </TiltedGridHero>
  );
}
