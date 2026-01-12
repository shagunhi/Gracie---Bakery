# 🧁 Gracie! Boutique Bakery Website

A professional, responsive multi-page website for a boutique bakery, designed with a "Coquette" pink aesthetic. This project was developed during my **Web Development Internship** to demonstrate mastery of Advanced HTML5 and CSS3 without the use of JavaScript or frameworks.

## 🌟 Project Overview
* **Theme:** High-end, boutique bakery (Gracie!).
* **Tech Stack:** HTML5, CSS3.
* **Design Philosophy:** Mobile-first, semantic HTML, and accessibility-focused.

## 🎨 Key Features
* **CSS-Only Interactivity:**
    * **Pricing Toggle:** Switches between "Single Piece" and "Gift Box" prices using the Checkbox Hack (No JS).
    * **Dropdown Navigation:** Multi-level nested menus on hover.
    * **Form Validation:** Visual feedback (green/red borders) based on input validity using CSS pseudo-classes.
* **Advanced Layouts:**
    * **CSS Grid:** used for the "Cakes" product showcase and split navigation.
    * **Flexbox:** Used for the "About Us" story layout and responsive alignment.
    * **Sticky Footer:** Implementation of a flexbox-based sticky footer that stays at the bottom of the viewport.
* **Visual Effects:**
    * Glassmorphism (frosted glass effect) on menu cards.
    * Custom CSS animations (hover zoom, floating hero text).
    * "No Weird Lines" minimalist billing table design.

## 📂 Folder Structure
```text
project-root/
│
├── index.html       # Landing Page (Hero, Categories)
├── about.html       # Story Page (Flexbox Layout)
├── services.html    # Cakes Page (Grid Layout)
├── pricing.html     # Desserts Menu (CSS Toggle)
├── contact.html     # Contact Form (Validation)
├── billing.html     # Bonus Checkout Page
│
├── css/             # Organized CSS Architecture
│   ├── main.css     # Global variables & layout
│   ├── layout.css   # Specific layout rules
│   ├── services.css # Grid styles
│   ├── contact.css  # Form styles
│   └── ...
│
└── README.md        # Project Documentation

🚀 Challenges & Solutions
Challenge: Creating a functional pricing toggle without JavaScript.

Solution: Utilized the <input type="checkbox"> peer selector (:checked ~ .content) to control the display properties of pricing elements.

Challenge: Keeping the footer at the bottom on pages with less content (like Billing).

Solution: Applied min-height: 100vh and flex-direction: column to the body, allowing margin-top: auto on the footer to push it down.

Challenge: Implementing a complex layout without Bootstrap.

Solution: Built a custom grid system using grid-template-columns and media queries for full responsiveness.

✨ Credits
Developer: Shagun Kumari

Fonts: Quicksand & Dancing Script (Google Fonts)

Icons: FontAwesome