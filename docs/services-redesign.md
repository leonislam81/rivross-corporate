# RIVROSS Services Redesign

## Plan

1. Extract the eight service groups and every listed service from the supplied reference graphics.
2. Keep the public copy in English, correct only obvious typography, and avoid unverified claims from promotional artwork.
3. Generate one clean, text-free archive hero image plus one consistent landscape image for each service group. Reuse each group image on its listing card and matching single page.
4. Update the existing eight service records in place through a versioned one-time migration, preserving record IDs and setting the new names, content, categories, image paths, and display order. Keep admin editing through the existing Service Details fields.
5. Redesign the Services archive as a clear introduction followed by eight image-led service cards and a contact CTA. Redesign each single service template around its matching image, overview, service list, optional editor-supplied process, and inquiry link.
6. Preview the archive and representative single pages locally, check responsive layouts, then publish a versioned theme release.

## Source notes

The user-provided service posters and overview poster are the content source. Their headings and service names are transcribed below. Decorative slogans, claims, spellings inside generated artwork, and apparent logos are not copied into page copy. The website copy remains editable in WordPress.

## Collected catalogue

### 01. Architectural & Finishing Services

Tagline: Finishing details that bring a space together.

Overview: From surface preparation to ceiling details, this service coordinates the finishes that complete residential and commercial spaces.

- Plaster & Wall Finishing
- Floor & Wall Tiles Installation
- Marble & Granite Work
- Interior & Exterior Painting
- Putty, Polish & Finishing
- Gypsum & False Ceiling

### 02. Electrical Services

Tagline: Practical electrical work for modern spaces.

Overview: Electrical installation and supply support for homes, offices, and buildings, organized around the requirements of each space.

- Electrical Wiring
- Switch, Socket & Fittings
- Distribution Board & Circuit Breaker
- Lighting System Installation
- Generator Supply & Installation
- Substation & IPS Installation

### 03. Plumbing & Sanitary Services

Tagline: Water and sanitary systems, carefully coordinated.

Overview: Plumbing, drainage, bathroom fittings, pumps, and water storage solutions for everyday building use.

- Water Supply Line
- Drainage & Wastewater Line
- Bathroom Fittings
- Commode, Basin & Shower Installation
- Water Pump Supply & Installation
- Water Reservoir System

### 04. Mechanical & Specialized Services

Tagline: Essential building systems, brought together.

Overview: A coordinated scope covering vertical transport, climate control, fire protection, and building security systems.

- Lift Supply & Installation
- HVAC & Air Conditioning
- Firefighting System
- Fire Alarm System
- CCTV & Security System
- Intercom & Networking

### 05. Doors, Windows & Exterior Services

Tagline: Carefully finished openings and exterior details.

Overview: Door, window, glazing, metalwork, facade, and waterproofing work coordinated around the property design.

- Aluminium & Glass Work
- Thai Aluminium & Window Installation
- Door, Lock & Fittings
- Grill & Steel Work
- Building Facade Work
- Waterproofing Services

### 06. Interior & External Development Services

Tagline: Interior improvements and site development in one scope.

Overview: Interior design and joinery alongside boundary, driveway, parking, rooftop, and landscape development work.

- Interior Design & Implementation
- Kitchen Cabinet Installation
- Wardrobe Installation
- Boundary Wall Construction
- Driveway & Parking Development
- Rooftop Development & Landscaping

### 07. Building Management & Security Services

Tagline: People and building support for day-to-day operations.

Overview: Security, on-site management, and support staff services organized around the needs of each property.

- Security Guard Service
- Building Manager Service
- Management & Support Staff

### 08. Additional City Services

Tagline: Practical support for shared urban spaces.

Overview: A broad set of property and city support services spanning safety, cleaning, building systems, security, and connectivity.

- Fire & Safety Service
- Cleaning Staff Service
- Electromechanical Service
- Plumbing Service
- Interior Service
- Lift Service
- CCTV Service
- Security Guard Service
- Internet Service

## Implementation notes

- The current theme already has an editable `rivross_service` post type with title, excerpt, page body, featured image, category, tagline, introduction, highlights, per-item descriptions, process, image, gallery, inquiry URL, and display order fields.
- The existing local catalogue has eight starter posts. Migration updates these existing records rather than deleting and recreating them.
- The provided reference graphics are inspiration and service-name sources only; generated page imagery will be clean photography without embedded text, logo, or watermark.
- There are 48 individual line items across the eight groups.
- The reference graphics do not specify a delivery process, so the process fields remain blank until RIVROSS confirms the correct steps; the editor can add them later.
- The service editor's `Service Item Descriptions` field uses one line per item in the same order as `What We Deliver`. Single-service pages render each explanation under its matching item; an empty description line leaves that item title intact.
- A one-time migration seeds concise, scope-qualified descriptions for the 48 listed items only when that service's description field is empty. Editors can replace or revise these descriptions in the dashboard without later theme updates overwriting them.

## Generated website imagery

The nine generated, text-free images are stored in `assets/images/services-redesign/` as optimized landscape JPEGs:

- `services-hero.jpg` — Services archive hero
- `architectural-finishing.jpg`
- `electrical-services.jpg`
- `plumbing-sanitary.jpg`
- `mechanical-specialized.jpg`
- `doors-windows-exterior.jpg`
- `interior-external-development.jpg`
- `building-management-security.jpg`
- `additional-city-services.jpg`
