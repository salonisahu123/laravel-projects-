// ==========================================
// TAUPHA LUXURY GIFTING - APPLICATION ENGINE
// ==========================================

// --- DATABASE: PRODUCTS, PACKAGING & FILLERS ---

const PRE_CURATED_HAMPERS = [
  // --- CORE PILLAR 1: REAL DIARIES & PLANNERS (USER UPLOADED COLLECTION) ---
  {
    id: "prod-diary-real-1",
    name: "Royale Starlight Black Shimmer Executive Diary",
    image: "assets/diary_black_shimmer_organizer.jpg",
    description: "Ultra-sleek textured shimmer finish executive diary with magnetic strap closure, integrated pen loop, and 192 ruled sheets of 80 GSM natural paper.",
    price: 449,
    oldPrice: 599,
    rating: 4.9,
    reviewsCount: 156,
    category: "Diaries",
    tag: "Bestseller",
    contents: ["192 Ruled Pages (80 GSM)", "Starlight Black Shimmer Cover", "Magnetic Lock Strap", "Built-in Pen Loop", "Custom Gold/Blind Debossing Support"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-2",
    name: "Nordic Heather Grey Fabric Diary with Wood Clasp",
    image: "assets/diary_heather_grey_wood_clasp.jpg",
    description: "Premium woven heather grey linen canvas hardcover diary paired with a laser-engraved natural oak wood magnetic clasp & ribbon bookmark.",
    price: 499,
    oldPrice: 650,
    rating: 5.0,
    reviewsCount: 94,
    category: "Diaries",
    tag: "New Launch",
    contents: ["Linen Canvas Fabric Hardcover", "Laser-Engraved Real Wood Clasp", "Magnetic Snap Closure", "Satin Bookmark Ribbon", "Acid-free 80 GSM Pages"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-3",
    name: "Royal Indigo Blue Canvas Diary with Wood Clasp",
    image: "assets/diary_denim_blue_wood_clasp.jpg",
    description: "Deep royal indigo blue textured fabric notebook with laser-etched wooden magnetic strap, lay-flat binding and ribbon bookmark.",
    price: 499,
    oldPrice: 650,
    rating: 4.9,
    reviewsCount: 112,
    category: "Diaries",
    tag: "Trending",
    contents: ["Royal Indigo Woven Texture", "Natural Wood Magnetic Clasp", "180° Lay-Flat Thread Binding", "Custom Logo Engraving on Wood", "Matching Bookmark"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-4",
    name: "Midnight Onyx Woven Fabric Diary with Wood Clasp",
    image: "assets/diary_onyx_black_wood_clasp.jpg",
    description: "Heavy-weave midnight onyx black canvas hardcover diary featuring a custom-engraved teak wood magnetic lock strap & document pocket.",
    price: 499,
    oldPrice: 650,
    rating: 4.9,
    reviewsCount: 89,
    category: "Diaries",
    tag: "Executive Classic",
    contents: ["Midnight Onyx Woven Texture", "Teak Wood Accent Magnetic Clasp", "Expandable Inner Pocket", "80 GSM Ruled Cream Paper", "Precision UV / Laser Branding"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-5",
    name: "Dual-Tone Azure & Navy Executive Leatherette Diary",
    image: "assets/diary_dual_navy_sky_leather.jpg",
    description: "Sophisticated dual-tone sky blue & deep navy leatherette diary with perimeter border stitching and curved magnetic button flap closure.",
    price: 420,
    oldPrice: 550,
    rating: 4.8,
    reviewsCount: 128,
    category: "Diaries",
    tag: "Dual-Tone Edition",
    contents: ["Dual-Tone PU Leatherette Design", "Stitched Perimeter Border Frame", "Curved Magnetic Button Flap", "Internal Visiting Card Pockets", "192 Pages 80 GSM Ruled"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-6",
    name: "Imperial Navy Suede Diary with Integrated Pen Dock",
    image: "assets/diary_suede_navy_penslot.jpg",
    description: "Ultra-soft touch royal navy blue suede executive notebook featuring a precision side recessed pen dock, gold spine accent, and satin bookmark.",
    price: 520,
    oldPrice: 680,
    rating: 5.0,
    reviewsCount: 78,
    category: "Diaries",
    tag: "Velvet Suede",
    contents: ["Plush Navy Suede Hardcover", "Recessed Side Pen Dock", "Gold Trim Spine Accent", "80 GSM Natural Shade Ruled Pages", "Custom Foil Stamping"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-7",
    name: "Matte Charcoal Suede Diary with Integrated Pen Dock",
    image: "assets/diary_suede_black_penslot.jpg",
    description: "Minimalist matte charcoal black velvety suede journal with side pen dock, clean perimeter stitching, and ribbon marker.",
    price: 520,
    oldPrice: 680,
    rating: 4.9,
    reviewsCount: 84,
    category: "Diaries",
    tag: "Minimalist Matte",
    contents: ["Matte Charcoal Suede Cover", "Integrated Side Pen Dock", "192 Pages Premium 80 GSM Ruled", "Gold Accent Trimming", "Debossed Logo Ready"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-8",
    name: "Luxe Velvet Indigo Blue Journal with Gold Clasp",
    image: "assets/diary_velvet_indigo_gold_lock.jpg",
    description: "Plush royal indigo velvet hardcover journal equipped with a 24K gold-plated metallic magnetic buckle lock plate and matching ribbon placeholder.",
    price: 550,
    oldPrice: 720,
    rating: 5.0,
    reviewsCount: 65,
    category: "Diaries",
    tag: "Gold Lock Edition",
    contents: ["Plush Royal Indigo Velvet Fabric", "24K Gold-Plated Metallic Lock Plate", "Magnetic Flap Snapping Closure", "192 Ruled Acid-Free Pages", "Laser Engraved Logo Support"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-9",
    name: "Luxe Velvet Carbon Charcoal Journal with Gold Clasp",
    image: "assets/diary_velvet_charcoal_gold_lock.jpg",
    description: "Deep carbon charcoal velvet hardcover executive notebook with brushed gold-plated magnetic buckle clasp and gilded page edge accents.",
    price: 550,
    oldPrice: 720,
    rating: 4.9,
    reviewsCount: 92,
    category: "Diaries",
    tag: "Gold Lock Edition",
    contents: ["Carbon Charcoal Soft Velvet", "Brushed Gold Metallic Clasp Lock", "Lay-flat 180° Binding", "Satin Bookmark Ribbon", "Metallic Gold Stamping"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-10",
    name: "Royal Cobalt Suede Journal with Gold Trim & Bookmark",
    image: "assets/diary_suede_navy_penslot_alt.jpg",
    description: "Premium royal cobalt velvet-suede executive notebook featuring integrated pen docking groove, gold-accented spine stitching, and satin bookmark ribbon.",
    price: 520,
    oldPrice: 680,
    rating: 4.9,
    reviewsCount: 104,
    category: "Diaries",
    tag: "Signature Suede",
    contents: ["Cobalt Blue Suede Hardcover", "Precision Pen Dock Slot", "Gold Spine Accents", "192 Ruled Pages (80 GSM)", "Custom Metallic Logo Deboss"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-11",
    name: "Terracotta Sienna Textured Diagonal Executive Journal",
    image: "assets/diary_terracotta_diagonal_texture.jpg",
    description: "Warm terracotta sienna dual-texture hardcover notebook with diagonal fine-line embossed upper block, smooth debossing lower banner, and matching ribbon marker.",
    price: 460,
    oldPrice: 620,
    rating: 5.0,
    reviewsCount: 88,
    category: "Diaries",
    tag: "Textured Diagonal",
    contents: ["Terracotta Sienna Textured Cover", "Diagonal Fine-Line Geometric Emboss", "192 Pages 80 GSM Acid-Free Paper", "Blind / Gold Deboss Lower Banner", "Satin Ribbon Marker"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-12",
    name: "Nordic Ash Grey Corduroy Journal with Silver Charm",
    image: "assets/diary_grey_corduroy_charm.jpg",
    description: "Tactile ribbed corduroy fabric hardcover diary in elegant ash grey, complemented with smooth base trim and a hanging silver metal charm bookmark pendant.",
    price: 480,
    oldPrice: 640,
    rating: 4.9,
    reviewsCount: 76,
    category: "Diaries",
    tag: "Ribbed Corduroy",
    contents: ["Ash Grey Ribbed Corduroy Fabric", "Silver Metal Bookmark Charm Pendant", "Dual-Texture Two-Tone Border", "80 GSM Eye-Care Cream Ruled", "Custom Metal Pendant Engraving"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-13",
    name: "Midnight Onyx Corduroy Journal with Silver Charm",
    image: "assets/diary_black_corduroy_charm.jpg",
    description: "Deep midnight onyx ribbed corduroy journal featuring shimmer-finish lower base border, lay-flat thread binding, and custom metal charm pendant placeholder.",
    price: 480,
    oldPrice: 640,
    rating: 4.9,
    reviewsCount: 95,
    category: "Diaries",
    tag: "Ribbed Corduroy",
    contents: ["Midnight Onyx Ribbed Texture", "Dual-Finish Shimmer Lower Band", "Hanging Metallic Charm Bookmark", "192 Pages (80 GSM)", "Precision UV / Foil Logo Print"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-14",
    name: "Imperial Obsidian Journal with 24K Gold Gilded Edges",
    image: "assets/diary_black_gold_edge_pendant.jpg",
    description: "Ultra-luxury obsidian textured executive journal featuring 24K gold gilded page edges, border gold trim accent, and a metallic bookmark pendant.",
    price: 580,
    oldPrice: 750,
    rating: 5.0,
    reviewsCount: 118,
    category: "Diaries",
    tag: "Gold Gilded Edges",
    contents: ["24K Gold Gilded Page Edges", "Obsidian Micro-Textured Cover", "Perimeter Gold Border Trimming", "Metallic Pendant Charm Ribbon", "Gold Hot Foil Logo Personalization"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-15",
    name: "Matte Obsidian Geometric Diagonal Grain Journal",
    image: "assets/diary_charcoal_geometric_lines.jpg",
    description: "Contemporary matte obsidian hardcover diary with precision debossed geometric diagonal grain stripes, premium lay-flat thread binding, and ribbon bookmark.",
    price: 450,
    oldPrice: 600,
    rating: 4.9,
    reviewsCount: 82,
    category: "Diaries",
    tag: "Geometric Grain",
    contents: ["Geometric Diagonal Grain Debossing", "Matte Obsidian Hardcover", "192 Pages 80 GSM Ruled", "Smyth-Sewn 180° Lay-Flat", "Laser Engraved / Debossed Logo"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-16",
    name: "Classic Moleskine Matte Black Journal with Elastic Band",
    image: "assets/diary_matte_black_elastic_band.png",
    description: "Iconic executive matte black hardbound notebook featuring heavy-duty elastic closure band, expandable back storage pocket, and silk ribbon marker.",
    price: 399,
    oldPrice: 550,
    rating: 4.9,
    reviewsCount: 164,
    category: "Diaries",
    tag: "Minimalist Classic",
    contents: ["192 Ruled Pages (80 GSM Bleed-Proof)", "Heavy-Duty Elastic Closure Band", "Expandable Inner Document Pocket", "Smyth-Sewn 180° Lay-Flat", "Laser / Screen Deboss Ready"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-17",
    name: "European Pastel Soft-Touch Flexi Leatherette Stack (5 Shades)",
    image: "assets/diary_pastel_softcover_stack.png",
    description: "Contemporary European soft-touch flexi leatherette notebooks available in 5 curated pastel hues (Dusty Teal, Slate Grey, Ochre Tan, Warm Mocha, Coral Rust).",
    price: 380,
    oldPrice: 520,
    rating: 4.9,
    reviewsCount: 138,
    category: "Diaries",
    tag: "Flexi Soft-Touch",
    contents: ["Flexible Soft-Touch Leatherette", "5 Curated Colorways Available", "Rounded Ergonomic Corners", "160 Ruled Bleed-Resistant Sheets", "Blind Debossing Support"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-18",
    name: "Filigree Gold Geometric Lattice Clasp Organizer (Trio Edition)",
    image: "assets/diary_lattice_gold_buckle_trio.png",
    description: "Ultra-luxury executive PU leather journal featuring an exquisite laser-cut 24K gold filigree lattice buckle magnetic lock strap. Available in Jet Black, Crimson Red & Cobalt Blue.",
    price: 520,
    oldPrice: 699,
    rating: 5.0,
    reviewsCount: 112,
    category: "Diaries",
    tag: "Gold Filigree",
    contents: ["24K Gold Filigree Lattice Clasp", "Premium PU Leatherette Finish", "Available in 3 Signature Colors", "192 Pages 80 GSM Ruled Paper", "Custom Engraved Metal Buckle Plate"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-19",
    name: "Vintage Antiqued Leatherette with Interlocking Geometric Gold Buckle",
    image: "assets/diary_vintage_leather_gold_interlock.png",
    description: "Vintage-distressed Italian grain leatherette journal with interlocking geometric gold buckle lock. Crafted in Cognac Tan, Onyx Black, and Midnight Navy.",
    price: 540,
    oldPrice: 720,
    rating: 4.9,
    reviewsCount: 97,
    category: "Diaries",
    tag: "Vintage Luxury",
    contents: ["Antiqued Vintage Grain Texture", "Interlocking Geometric Gold Buckle", "Perimeter Border Stitching", "192 Ruled Acid-Free Pages", "Gold Foil Logo Stamping Ready"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-20",
    name: "Frosted Nubuck Executive Organizer with Circular Metal Snap & Pen Loop",
    image: "assets/diary_circle_metal_snap_penloop.png",
    description: "Tactile frosted nubuck leatherette organizer with brushed circular metal snap button, elastic side pen holder, and included metal ballpoint pen. Available in 4 corporate shades.",
    price: 499,
    oldPrice: 650,
    rating: 4.9,
    reviewsCount: 88,
    category: "Diaries",
    tag: "Nubuck Snap",
    contents: ["Frosted Nubuck PU Finish", "Brushed Metal Circle Snap Lock", "Built-in Elastic Pen Loop + Pen", "192 Ruled Pages (80 GSM)", "Screen Print / Deboss Ready"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-21",
    name: "Mustard Ochre Vegan Leather Journal with Button Snap Strap",
    image: "assets/diary_mustard_tan_button_strap.png",
    description: "Warm mustard ochre smooth vegan leather notebook with rounded button snap closure flap, contrast ribbon marker, and lay-flat thread bound spine.",
    price: 449,
    oldPrice: 599,
    rating: 4.8,
    reviewsCount: 79,
    category: "Diaries",
    tag: "Ochre Leather",
    contents: ["Mustard Ochre Vegan Leather", "Rounded Button Snap Strap", "192 Ruled Pages (80 GSM)", "Contrast Silk Bookmark Ribbon", "Blind / Gold Deboss Supported"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-22",
    name: "Slate Charcoal Woven Linen Fabric with Minimalist Magnetic Strap",
    image: "assets/diary_charcoal_linen_minimal_strap.png",
    description: "Contemporary slate charcoal textured linen fabric hardcover journal with minimalist dark metal magnetic clasp strap and inner visiting card slots.",
    price: 470,
    oldPrice: 620,
    rating: 4.9,
    reviewsCount: 91,
    category: "Diaries",
    tag: "Linen Minimal",
    contents: ["Slate Charcoal Linen Fabric", "Minimalist Magnetic Clasp Strap", "Lay-Flat Smyth Sewn Binding", "192 Bleed-Resistant Ruled Pages", "Laser Engraved Logo on Clasp"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-23",
    name: "Cognac Tan Executive Leatherette with Greek Key Band & Metal Laser Plate",
    image: "assets/diary_cognac_greek_band_metalplate.png",
    description: "Grand cognac tan executive organizer notebook with Greek key embossed middle band and brushed stainless steel laser-engraving nameplate strap.",
    price: 530,
    oldPrice: 699,
    rating: 5.0,
    reviewsCount: 114,
    category: "Diaries",
    tag: "Greek Key Band",
    contents: ["Cognac Tan Executive Leatherette", "Greek Key Embossed Middle Border", "Brushed Metal Laser Nameplate", "192 Pages 80 GSM Ruled Paper", "Custom Corporate Plate Engraving"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-24",
    name: "Denim Woven Fabric Journal with Ruler Edge & Elastic Band (Trio Edition)",
    image: "assets/diary_denim_ruler_elastic_band.jpg",
    description: "Multifunctional denim fabric notebook featuring embossed metric ruler along the outer edge, color-matched elastic band, and pen holder. Available in Indigo Blue, Burnt Sienna & Mocha Brown.",
    price: 420,
    oldPrice: 560,
    rating: 4.9,
    reviewsCount: 106,
    category: "Diaries",
    tag: "Ruler Denim",
    contents: ["Denim Woven Texture Cover", "Embossed Metric Edge Ruler", "Vertical Elastic Tension Band", "Pen Holder Loop Attached", "192 Ruled Pages (80 GSM)"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-25",
    name: "Modern Tangram Origami Geometric Seam Leatherette Journal (4 Shades)",
    image: "assets/diary_origami_geometric_leather.png",
    description: "Avant-garde geometric tangram seam paneled journal with precision diagonal stitched panels in Matte Black, Azure Blue, Vibrant Lime & Royal Navy.",
    price: 460,
    oldPrice: 620,
    rating: 5.0,
    reviewsCount: 125,
    category: "Diaries",
    tag: "Origami Geometric",
    contents: ["Tangram Geometric Panel Stitching", "Soft-Touch Matte Leatherette", "Available in 4 Modern Colors", "192 Ruled Pages (80 GSM)", "Precision Logo Debossing on Triangle Panel"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-real-26",
    name: "Smart Multi-Pocket Woven Canvas Organizer with Front Card & Pen Slip (4 Shades)",
    image: "assets/diary_canvas_front_card_pocket.png",
    description: "Utility executive woven canvas organizer featuring external stitched card holder pocket, elastic pen slip, and phone pocket. Available in Terracotta, Heather Grey, Dark Chocolate & Denim Blue.",
    price: 499,
    oldPrice: 650,
    rating: 5.0,
    reviewsCount: 143,
    category: "Diaries",
    tag: "Multi-Pocket Canvas",
    contents: ["Heavy Woven Canvas Fabric", "Front Visiting Card Holder Pocket", "Integrated Pen Slip & Phone Dock", "Contrast Perimeter Stitching", "192 Pages 80 GSM Ruled Sheets"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-1",
    name: "Executive Magnetic Clasp Diary with Pen Loop",
    image: "https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600&auto=format&fit=crop",
    description: "Premium PU leather diary with magnetic closure strap, pen holder loop, and 192 ruled pages of 80 GSM natural shade paper.",
    price: 349,
    oldPrice: 450,
    rating: 4.9,
    reviewsCount: 142,
    category: "Diaries",
    tag: "Bestseller",
    contents: ["192 Ruled Pages (80 GSM)", "PU Leather Magnetic Clasp", "Pen Loop Holder", "Bookmark Ribbon", "Custom Blind Debossing Support"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-2",
    name: "Smart 10000mAh Powerbank Tech Diary",
    image: "https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600&auto=format&fit=crop",
    description: "High-tech organizer diary featuring built-in 10,000 mAh power bank with 3-in-1 charging cables (Type-C, Lightning, Micro-USB) and 16GB USB flash drive clasp.",
    price: 1299,
    oldPrice: 1599,
    rating: 5.0,
    reviewsCount: 98,
    category: "Diaries",
    tag: "Smart Tech",
    contents: ["10000mAh Integrated Power Bank", "3-in-1 Charging Cables", "16GB USB Drive Lock Clasp", "Refillable A5 Notebook", "Card & Document Slots"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-3",
    name: "Natural Bamboo Wood Hardcover Diary",
    image: "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop",
    description: "Sustainable bamboo wood diary with precision laser-etched custom logo, recycled kraft paper, and bamboo ballpoint pen.",
    price: 399,
    oldPrice: 499,
    rating: 4.8,
    reviewsCount: 65,
    category: "Diaries",
    tag: "Eco-Friendly",
    contents: ["Solid Real Bamboo Hardcover", "Recycled Kraft Inner Pages", "Matching Bamboo Ball Pen", "Laser Engraved Personalization"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-4",
    name: "Debossed A5 Corporate Daily Planner",
    image: "https://images.unsplash.com/photo-1517842645767-c639042777db?q=80&w=600&auto=format&fit=crop",
    description: "Elegant A5 hardcover notebook with customized blind debossing or metallic foil logo branding and monthly planner calendar sheets.",
    price: 299,
    oldPrice: 380,
    rating: 4.8,
    reviewsCount: 116,
    category: "Diaries",
    tag: "Corporate Classic",
    contents: ["Yearly & Monthly Planning Layouts", "Gold Gilded Page Edges", "Matte Textured Hardcover", "Perforated Tear-off Note Sections"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-diary-5",
    name: "Vintage Leather Bound Journal with Brass Lock",
    image: "https://images.unsplash.com/photo-1531346878377-a5be20888e57?q=80&w=600&auto=format&fit=crop",
    description: "Antique styled genuine leather bound journal featuring an antique metal brass buckle lock and handmade deckle-edge paper.",
    price: 599,
    oldPrice: 750,
    rating: 4.9,
    reviewsCount: 88,
    category: "Diaries",
    tag: "Vintage Luxury",
    contents: ["100% Genuine Buffalo Leather", "Antique Brass Buckle Clasp", "200 Pages Handmade Cotton Deckle Paper", "Leather Strap Binding"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },

  // --- CORE PILLAR 2: KEYCHAINS ---
  {
    id: "prod-key-1",
    name: "Full-Grain Leather Loop Keychain",
    image: "https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=600&auto=format&fit=crop",
    description: "Artisanal keychain made of vegetable-tanned full-grain leather loop held securely by gunmetal rivets and custom engraved name tag.",
    price: 199,
    oldPrice: 299,
    rating: 4.9,
    reviewsCount: 154,
    category: "Keychains",
    tag: "Bestseller",
    contents: ["Full Grain Tan Leather", "Gunmetal Iron Rings", "Debossed Brand Initials", "Drawstring Cotton Bag"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-key-2",
    name: "Brass Spinner & Bottle Opener Keychain",
    image: "https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=600&auto=format&fit=crop",
    description: "Polished heavy brass key ring featuring a satisfying bearing spinner and integrated bottle opener tool.",
    price: 249,
    oldPrice: 349,
    rating: 4.8,
    reviewsCount: 112,
    category: "Keychains",
    tag: "Multi-Tool",
    contents: ["High-Tensile Brass Alloy", "Precision Bearing Core", "Mini Bottle Opener Tool", "Sleek Slide Gift Tin Box"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-key-3",
    name: "Polished Chrome Carabiner Keychain",
    image: "https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=600&auto=format&fit=crop",
    description: "Heavy duty zinc alloy carabiner key holder with dual detachable split rings and laser engraved corporate monogram.",
    price: 179,
    oldPrice: 240,
    rating: 4.7,
    reviewsCount: 89,
    category: "Keychains",
    tag: "Heavy Duty",
    contents: ["Zinc Alloy Chrome Body", "Spring-loaded Carabiner Hook", "Dual Heavy Split Keyrings", "Protective Pouch"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-key-4",
    name: "Laser-Engraved Wooden Rectangle Keychain",
    image: "https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=600&auto=format&fit=crop",
    description: "Natural birchwood key tag with high-definition laser engraved photo, calendar anniversary date, or corporate emblem.",
    price: 129,
    oldPrice: 199,
    rating: 4.8,
    reviewsCount: 94,
    category: "Keychains",
    tag: "Eco Wood",
    contents: ["Real Birchwood Slab", "Smooth Polished Edges", "Stainless Steel Key Loop", "Laser Etched Custom Design"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },

  // --- CORE PILLAR 3: CARD HOLDERS (REAL FACTORY COLLECTION) ---
  {
    id: "prod-card-real-1",
    name: "Wave Noir Stainless Steel & Vegan Leather Card Case",
    image: "assets/cardholder_wave_black_steel.jpg",
    description: "Ergonomic S-curve brushed stainless steel shell combined with textured midnight black leatherette sleeve and soft velvet inner bed. Features easy-slide thumb extraction.",
    price: 249,
    oldPrice: 380,
    rating: 4.9,
    reviewsCount: 148,
    category: "Card Holders",
    tag: "Wave Notch",
    contents: ["Brushed Stainless Steel S-Curve Shell", "Textured Black Vegan Leather Sleeve", "Velvet Interior Scratch Protection", "Holds 15-20 Business Cards / 6-8 Credit Cards", "Precision Fiber Laser Engraving on Steel"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-2",
    name: "Executive Obsidian Leatherette Case with Steel Laser Plate",
    image: "assets/cardholder_classic_black_steel_clasp.jpg",
    description: "Rich fine-grain black vegan leather case with side-mounted brushed stainless steel magnetic lock strip, designed for high-definition corporate logo & name etching.",
    price: 229,
    oldPrice: 350,
    rating: 5.0,
    reviewsCount: 162,
    category: "Card Holders",
    tag: "Steel Clasp Plate",
    contents: ["Fine-Grain Obsidian Black Vegan Leather", "Brushed Stainless Steel Laser Engraving Strip", "Strong Concealed Magnetic Flap", "Scratch-Resistant Microfiber Lining", "Holds Up to 25 Visiting Cards"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-3",
    name: "Minimalist Pearl Grey Leatherette Case with Steel Laser Plate",
    image: "assets/cardholder_pearl_grey_steel_clasp.jpg",
    description: "Modern Scandinavian pearl grey matte leatherette exterior featuring a brushed stainless steel magnetic clasp and personalization plate.",
    price: 229,
    oldPrice: 350,
    rating: 4.9,
    reviewsCount: 119,
    category: "Card Holders",
    tag: "Pearl Grey Matte",
    contents: ["Scandinavian Pearl Grey Matte Finish", "Brushed Stainless Steel Magnetic Clasp", "Ultra-Slim Pocket Profile", "Soft Microfiber Interior", "Laser Engraving Support"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-4",
    name: "Cognac Tan Geometric Cutout Frame Card Case",
    image: "assets/cardholder_tan_geometric_steel_frame.jpg",
    description: "Warm cognac tan vegan leather with an architectural open geometric stainless steel framework and centered laser engraving plaque.",
    price: 269,
    oldPrice: 399,
    rating: 5.0,
    reviewsCount: 134,
    category: "Card Holders",
    tag: "Geometric Cutout",
    contents: ["Warm Cognac Tan Vegan Leather", "Architectural Stainless Steel Open Frame", "Centered Brushed Engraving Plaque", "Hidden Magnetic Closure", "Holds 20 Business Cards"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-5",
    name: "Matte Carbon Geometric Cutout Frame Card Case",
    image: "assets/cardholder_black_geometric_steel_frame.jpg",
    description: "Stealth matte carbon black vegan leather encased in an architectural geometric cutout stainless steel frame with centered engraving plate.",
    price: 269,
    oldPrice: 399,
    rating: 5.0,
    reviewsCount: 156,
    category: "Card Holders",
    tag: "Geometric Cutout",
    contents: ["Stealth Carbon Black Vegan Leather", "Geometric Cutout Stainless Steel Exoskeleton", "Centered Logo & Name Engraving Plaque", "Velvet-Lined Interior Bed", "Magnetic Snap Seal"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-6",
    name: "Arched Obsidian Leatherette Case with Gold Clasp Strip",
    image: "assets/cardholder_curved_black_gold_clasp.jpg",
    description: "Sleek obsidian black vegan leather featuring an arched ergonomic flap and brushed gold metallic magnetic clasp strip for precision laser engraving.",
    price: 259,
    oldPrice: 380,
    rating: 5.0,
    reviewsCount: 142,
    category: "Card Holders",
    tag: "Gold Clasp Strip",
    contents: ["Obsidian Black Vegan Leather", "Brushed Gold Metallic Clasp Strip", "Arched Ergonomic Flap Design", "Concealed Magnetic Closure", "Holds 20-25 Visiting Cards"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-7",
    name: "Arched Pearl Grey Matte Case with Steel Clasp Strip",
    image: "assets/cardholder_curved_pearl_grey_steel_clasp.jpg",
    description: "Contemporary pearl grey matte vegan leather card case with arched contour flap and brushed stainless steel magnetic lock strip.",
    price: 239,
    oldPrice: 360,
    rating: 4.9,
    reviewsCount: 128,
    category: "Card Holders",
    tag: "Arched Steel Strip",
    contents: ["Scandinavian Pearl Grey Matte Finish", "Brushed Stainless Steel Clasp Strip", "Arched Contour Silhouette", "Soft Microfiber Interior", "Laser Name/Logo Engraving"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-real-8",
    name: "Arched Saddle Tan Leatherette Case with Steel Clasp Strip",
    image: "assets/cardholder_curved_saddle_tan_steel_clasp.jpg",
    description: "Rich saddle tan vegan leather featuring arched flap silhouette and horizontal brushed stainless steel magnetic clasp strip.",
    price: 249,
    oldPrice: 370,
    rating: 5.0,
    reviewsCount: 139,
    category: "Card Holders",
    tag: "Arched Steel Strip",
    contents: ["Warm Saddle Tan Vegan Leather", "Brushed Stainless Steel Clasp Plate", "Arched Ergonomic Flap", "Hidden Magnetic Seal", "Holds up to 25 Cards"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-1",
    name: "Automatic Pop-Up RFID Aluminum Card Case",
    image: "https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?q=80&w=600&auto=format&fit=crop",
    description: "Smart aluminum card holder with bottom trigger mechanism that ejects 6 cards in a tiered cascade. Full RFID anti-theft blocking protection.",
    price: 249,
    oldPrice: 399,
    rating: 4.9,
    reviewsCount: 167,
    category: "Card Holders",
    tag: "Bestseller",
    contents: ["Aviation-Grade Aluminum Casing", "Ergonomic Pop-Up Slider Mechanism", "RFID Anti-Scanning Shield", "Holds 5-6 Standard Cards"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-2",
    name: "Classic Magnetic Leather Visiting Card Wallet",
    image: "https://images.unsplash.com/photo-1627123424574-724758594e93?q=80&w=600&auto=format&fit=crop",
    description: "Supple vegan leather visiting card case with hidden magnetic flap clasp and stainless steel reinforcement skeleton.",
    price: 180,
    oldPrice: 250,
    rating: 4.8,
    reviewsCount: 138,
    category: "Card Holders",
    tag: "Executive Classic",
    contents: ["Soft Textured PU Leather", "Stainless Steel Interior Core", "Magnetic Snap Flap", "Holds up to 25 Visiting Cards"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-3",
    name: "Laser-Engraved Walnut Wood Pocket Card Case",
    image: "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop",
    description: "Natural dark walnut wood pocket card case with magnetic wooden lid and personalized high-definition laser logo engraving.",
    price: 299,
    oldPrice: 399,
    rating: 4.9,
    reviewsCount: 74,
    category: "Card Holders",
    tag: "Handcrafted",
    contents: ["Solid Natural Walnut Wood", "Neodymium Magnetic Lid Seal", "Velvet Internal Cushioning", "Laser Engraved Name & Logo"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-card-4",
    name: "Carbon Fiber Slim Shield Card Wallet",
    image: "https://images.unsplash.com/photo-1627123424574-724758594e93?q=80&w=600&auto=format&fit=crop",
    description: "Real carbon fiber slim card protector with integrated cash money clip and flexible elastic webbing bands for up to 12 cards.",
    price: 399,
    oldPrice: 599,
    rating: 4.9,
    reviewsCount: 105,
    category: "Card Holders",
    tag: "Modern Minimalist",
    contents: ["Genuine Carbon Fiber Plates", "Spring Steel Money Clip", "Flexible Elastic Expandable Webbing", "RFID Blocking Protection"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },

  // --- 3-IN-1 EXECUTIVE COMBOS (DIARY + KEYCHAIN + CARD HOLDER) ---
  {
    id: "prod-combo-1",
    name: "Royale Black 3-in-1 Executive Gift Set",
    image: "assets/Royale_Black_3-Piece_Gift_Set.png",
    description: "A premier corporate box set containing a matte black A5 diary, metallic gunmetal keychain, stainless steel RFID card holder, and premium rollerball pen in a presentation gift box.",
    price: 799,
    oldPrice: 1100,
    rating: 5.0,
    reviewsCount: 184,
    category: "3-in-1 Combos",
    tag: "Best Value Set",
    contents: ["Matte Black Hardbound A5 Diary", "Gunmetal Heavy Keychain", "RFID Stainless Steel Card Case", "Metallic Roller Pen", "Luxury Velvet Presentation Box"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-combo-2",
    name: "Eco-Bamboo 3-in-1 Wooden Trio Box",
    image: "assets/Eco-Bamboo_3-in-1_Wooden_Trio.png",
    description: "Sustainable corporate gift box containing a natural bamboo hardcover diary, laser engraved wooden keychain, bamboo card case, and bamboo pen.",
    price: 899,
    oldPrice: 1250,
    rating: 4.9,
    reviewsCount: 92,
    category: "3-in-1 Combos",
    tag: "Eco Friendly",
    contents: ["Natural Bamboo Hardcover Diary", "Engraved Wood Rectangle Keychain", "Bamboo Magnetic Card Case", "Bamboo Ballpoint Pen", "Eco Kraft Gift Box"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-combo-3",
    name: "Vintage Tan Leather 3-Piece Executive Hamper",
    image: "assets/Vintage_Tan_Leather_3-in-1_Gift_Hamper.png",
    description: "Luxurious tan leatherette diary paired with matching full-grain leather loop keychain, magnetic visiting card holder, and metal pen.",
    price: 999,
    oldPrice: 1350,
    rating: 4.9,
    reviewsCount: 126,
    category: "3-in-1 Combos",
    tag: "Luxury Leather",
    contents: ["Tan Leatherette Executive Diary", "Full-Grain Leather Loop Keychain", "Magnetic Flap Leather Card Case", "Gold-Accented Ball Pen", "Hardboard Gift Box"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-combo-4",
    name: "Employee Onboarding Welcome Kit",
    image: "assets/Gold_&_Blue_Executive_Welcome_Onboarding_Kit.png",
    description: "Complete employee joining kit with hardbound navy blue diary, gold accent metal keychain, RFID card protector, metal flask, and custom welcome card.",
    price: 1199,
    oldPrice: 1600,
    rating: 5.0,
    reviewsCount: 145,
    category: "3-in-1 Combos",
    tag: "Corporate Joining Kit",
    contents: ["Navy Blue Executive Diary", "Gold Accent Metal Keychain", "Pop-Up RFID Card Holder", "Matte Stainless Steel Flask", "Custom Printed Welcome Card"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "curated-1",
    name: "The Royal Crimson Trunk",
    image: "https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=600&auto=format&fit=crop",
    description: "An elite red leather trunk loaded with gourmet chocolates, high-end cookies, salted pistachios, and a gold-wax greeting card.",
    price: 4999,
    oldPrice: 5999,
    rating: 4.9,
    reviewsCount: 124,
    category: "Celebrations",
    tag: "Bestseller",
    contents: ["Assorted Truffles Box (6 pcs)", "Caramel Crunch Cookies", "Premium Pistachios (100g)", "Authentic Saffron Threads", "Custom Gold Greetings Note"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "curated-2",
    name: "Gourmet Celebration Chest",
    image: "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop",
    description: "A luxury wooden box carrying premium cheese spreads, artisan crackers, Greek olives, organic honey, and sparkling fruit juice.",
    price: 6499,
    oldPrice: 7200,
    rating: 4.8,
    reviewsCount: 98,
    category: "Gourmet",
    tag: "Premium",
    contents: ["Chipotle Gouda Cheese", "Italian Olive Oil Crackers", "Stuffed Kalamata Olives", "Wildflower Organic Honey", "Sparkling Apple-Peach Cider"],
    isExclusive: true,
    isPersonalised: false,
    isCouple: true,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "curated-3",
    name: "Sweet Truffle Delight Box",
    image: "https://images.unsplash.com/photo-1511381939415-e44015466834?q=80&w=600&auto=format&fit=crop",
    description: "An elegant box featuring 24 handcrafted assorted Belgian dark chocolate truffles and salted caramel logs.",
    price: 2499,
    oldPrice: 2999,
    rating: 5.0,
    reviewsCount: 215,
    category: "Sweets",
    tag: "Trending",
    contents: ["Dark Truffle logs (12 pcs)", "White Cocoa Bars (4 pcs)", "Hazelnut Pralines (8 pcs)", "Salty Toffee Caramels"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: true,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "curated-4",
    name: "Pure Zen Wellness Hamper",
    image: "https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=600&auto=format&fit=crop",
    description: "Rejuvenate their senses with organic green tea, a ceramic diffuser, essential oils, and organic handmade body scrub soaps.",
    price: 3499,
    oldPrice: 3999,
    rating: 4.7,
    reviewsCount: 64,
    category: "Wellness",
    tag: "Self-Care",
    contents: ["Organic Chamomile Green Tea", "Ceramic Aroma Diffuser", "Lavender Essential Oil", "Shea Butter scrub soap", "Aromatic Scented Candle"],
    isExclusive: false,
    isPersonalised: false,
    isCouple: true,
    isLaunch: false,
    isJewellery: true,
    isDecor: false
  },
  {
    id: "curated-5",
    name: "Golden Morning Brew Casket",
    image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVRpcZm6oCO9dXFgiVtmmommZXn2sk3eMPXZMRURkDXg&s=10",
    description: "A coffee lover's absolute dream. Single-origin Arabica beans, a French press coffee maker, and artisanal wafer biscuits.",
    price: 3899,
    oldPrice: 4500,
    rating: 4.8,
    reviewsCount: 82,
    category: "Gourmet",
    tag: "Exclusive",
    contents: ["Single-Origin Arabica Blend (250g)", "Traditional French Press Maker", "Vanilla Butter Wafers", "Chocolate Biscotti pack"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "curated-6",
    name: "Luxury Lavender Spa Box",
    image: "https://images.unsplash.com/photo-1515377905703-c4788e51af15?q=80&w=600&auto=format&fit=crop",
    description: "A calming assortment of lavender bath salts, hand creams, scented pillars, and a soft waffle cotton hand towel.",
    price: 2999,
    oldPrice: 3499,
    rating: 4.6,
    reviewsCount: 47,
    category: "Wellness",
    tag: "Relax",
    contents: ["Calming Lavender Bath Salts", "Eucalyptus Hand Lotion", "Aromatic Wax Pillar", "Soft Waffle Cotton Towel"],
    isExclusive: false,
    isPersonalised: false,
    isCouple: true,
    isLaunch: true,
    isJewellery: true,
    isDecor: false
  },
  {
    id: "curated-7",
    name: "Festive Celebration Basket",
    image: "https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=600&auto=format&fit=crop",
    description: "Perfect for family milestones, containing premium dry fruits, rich saffron threads, dry sweets, and decorative brass lamps.",
    price: 5290,
    oldPrice: 5999,
    rating: 4.9,
    reviewsCount: 143,
    category: "Celebrations",
    tag: "Festive",
    contents: ["Jumbo Almonds (200g)", "Cashew Halves (200g)", "Saffron Extract Vial", "Brass Pooja oil Lamp", "Decorated Diwali Ribbon"],
    isExclusive: true,
    isPersonalised: false,
    isCouple: true,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "curated-8",
    name: "Artisanal Cheese & Platter Tray",
    image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1iVZfqE2vcNPv25QxKsIE7ENoX0bsBcIilw3hUoHy2GcSTb_kz-3ThRdA&s=10",
    description: "An elegant wooden charcuterie board paired with two premium cheeses, gourmet honey mustard, and dried figs.",
    price: 4599,
    oldPrice: 5200,
    rating: 4.8,
    reviewsCount: 59,
    category: "Gourmet",
    tag: "Platter",
    contents: ["Aged Cheddar Log", "Smoked Gouda Wheel", "Artisan Honey Mustard", "Dried Black Figs", "Oak Wood Platter Board"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "curated-9",
    name: "Royal Emerald Jewellery Box",
    image: "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?q=80&w=600&auto=format&fit=crop",
    description: "A luxury velvet casket holding premium dry snacks, organic green tea, and a beautiful handcrafted beaded jewellery case.",
    price: 5499,
    oldPrice: 6200,
    rating: 4.9,
    reviewsCount: 38,
    category: "Celebrations",
    tag: "Signature",
    contents: ["Velvet Jewellery Chest", "Roasted Almonds Jar", "Dried Apricots Pack", "Rose Herbal Tea Bag"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: true,
    isDecor: false
  },
  {
    id: "curated-10",
    name: "Gilded Ivory Decor Tray",
    image: "https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=600&auto=format&fit=crop",
    description: "A stunning gold-painted metallic serving platter loaded with premium cashews, seedless raisins, and two designer home votive stands.",
    price: 4299,
    oldPrice: 4800,
    rating: 4.7,
    reviewsCount: 42,
    category: "Celebrations",
    tag: "Decor Special",
    contents: ["Gold metallic lattice tray", "Salted Cashew Jar (150g)", "Organic Raisins Jar (150g)", "2 Golden Lotus Votives"],
    isExclusive: true,
    isPersonalised: false,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  // Jute Bags
  {
    id: "prod-jute-1",
    name: "The Eco-Classic Jute Tote",
    image: "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop",
    description: "An eco-friendly, premium quality natural jute tote bag with padded handles and spacious interior.",
    price: 499,
    oldPrice: 599,
    rating: 4.8,
    reviewsCount: 42,
    category: "Jute Bags",
    tag: "Eco Friendly",
    contents: ["Natural Jute Fiber", "Comfortable Cotton Handles", "Zipper Closure", "Waterproof Lining Inside"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-jute-2",
    name: "Leather-Trimmed Jute Shopper",
    image: "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop",
    description: "Sophisticated shopping bag combining organic jute weave with vegan leather side trims and handles.",
    price: 799,
    oldPrice: 999,
    rating: 4.9,
    reviewsCount: 26,
    category: "Jute Bags",
    tag: "Premium",
    contents: ["Golden Jute Weave", "Vegan Leather Accents", "Magnetic Button Snap", "Interior Utility Pocket"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-jute-3",
    name: "Gourmet Picnic Jute Basket",
    image: "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop",
    description: "Heavy-duty structured jute basket bag designed for luxury outdoor dining and hampers.",
    price: 1299,
    oldPrice: 1500,
    rating: 4.7,
    reviewsCount: 31,
    category: "Jute Bags",
    tag: "Hamper Special",
    contents: ["Structured Rectangular Base", "Reinforced Bamboo Handles", "Insulated Compartment", "Premium Suede Lining"],
    isExclusive: true,
    isPersonalised: false,
    isCouple: true,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },

  // Bottles & Tumblers
  {
    id: "prod-bottle-1",
    name: "Aero-Flask Smart Tumbler",
    image: "https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=600&auto=format&fit=crop",
    description: "Vacuum insulated double-walled tumbler with an LED temperature display lid and gold highlights.",
    price: 899,
    oldPrice: 1199,
    rating: 4.9,
    reviewsCount: 88,
    category: "Bottles & Tumblers",
    tag: "Best Seller",
    contents: ["Food-Grade 304 Stainless Steel", "LED Temperature Display Lid", "12-Hour Temp Retention", "Gold-foil Engraved Brand Box"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-bottle-2",
    name: "Titan Matte Black Insulated Bottle",
    image: "https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=600&auto=format&fit=crop",
    description: "Ultra-sleek matte black powder-coated flask, perfect for corporate onboarding and executive gifts.",
    price: 699,
    oldPrice: 850,
    rating: 4.8,
    reviewsCount: 54,
    category: "Bottles & Tumblers",
    tag: "Corporate Classic",
    contents: ["Dual-Wall Insulation", "Anti-Scratch Powder Coating", "Leak-Proof Loop Cap", "Silicone Gripper Ring"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-bottle-3",
    name: "Wooden-Texture Insulated Flask",
    image: "https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=600&auto=format&fit=crop",
    description: "Artistic flask featuring a high-definition wood grain wrap with copper insulation inside.",
    price: 999,
    oldPrice: 1200,
    rating: 4.7,
    reviewsCount: 19,
    category: "Bottles & Tumblers",
    tag: "Trending",
    contents: ["Sleek Maple Finish Wrap", "Copper-lined Vacuum Space", "Anti-Condensation Outer Wall", "BPA-Free Tritan Lid"],
    isExclusive: false,
    isPersonalised: false,
    isCouple: true,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },

  // Acrylic Products
  {
    id: "prod-acrylic-1",
    name: "Crystal-Clear Acrylic Desktop Organizer",
    image: "https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=600&auto=format&fit=crop",
    description: "Premium heavy-gauge clear acrylic desk tray with dividers for stationery, letters, and mobile phones.",
    price: 1499,
    oldPrice: 1800,
    rating: 4.8,
    reviewsCount: 35,
    category: "Acrylic Products",
    tag: "Desk Luxury",
    contents: ["Polished Diamond Edges", "4 Modular Divider Plates", "Anti-Slip Rubber Feet", "Logo Laser Engraving Support"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "prod-acrylic-2",
    name: "Golden Lattice Acrylic Trophy",
    image: "https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=600&auto=format&fit=crop",
    description: "Stunning recognition award blending clear acrylic sheets with a sandwich layer of gold lattice metal.",
    price: 1199,
    oldPrice: 1599,
    rating: 5.0,
    reviewsCount: 12,
    category: "Acrylic Products",
    tag: "Recognition",
    contents: ["15mm Thick Solid Acrylic", "Anodized Gold Metal Cutout", "Heavy Wooden Base Pedestal", "Velvet Gift Packaging Box"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },

  // Wooden Products
  {
    id: "prod-wood-1",
    name: "Hand-Carved Rosewood Tea Box",
    image: "https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=600&auto=format&fit=crop",
    description: "Exquisite rosewood storage casket with 6 velvet compartments to store premium tea bags or dry fruits.",
    price: 1899,
    oldPrice: 2200,
    rating: 4.9,
    reviewsCount: 76,
    category: "Wooden Products",
    tag: "Handcrafted",
    contents: ["Solid Aged Rosewood", "Brass Hinge Fittings", "6 Red Velvet Compartments", "Traditional Hand Polish"],
    isExclusive: true,
    isPersonalised: false,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "prod-wood-2",
    name: "Executive Mahogany Organizer",
    image: "https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=600&auto=format&fit=crop",
    description: "Multipurpose premium desk organizer featuring slots for pens, watches, notebooks, and a cardholder.",
    price: 2499,
    oldPrice: 2999,
    rating: 4.8,
    reviewsCount: 52,
    category: "Wooden Products",
    tag: "Executive",
    contents: ["Genuine Mahogany Wood", "Integrated Pen Loops", "Card Slide Slots", "Gift Envelope with Foil Ribbons"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: true
  },

  // Keychains
  {
    id: "prod-key-5",
    name: "Crystal Acrylic Photo & QR Tag Keychain",
    image: "https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=600&auto=format&fit=crop",
    description: "High-clarity cast acrylic keychain featuring double-sided vibrant UV printing with custom photo, Spotify song code, or corporate QR badge.",
    price: 149,
    oldPrice: 199,
    rating: 4.8,
    reviewsCount: 78,
    category: "Keychains",
    tag: "Trending Tag",
    contents: ["4mm Cast High-Clarity Acrylic", "Dual-Sided UV Color Imprint", "Stainless Steel Chain & Ring", "Anti-Scratch Coating"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: true,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-key-6",
    name: "Heavy-Duty Dual-Ring Gunmetal Keychain",
    image: "https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=600&auto=format&fit=crop",
    description: "Electroplated gunmetal alloy keychain featuring two independently rotating split rings and laser engraved name monogram.",
    price: 229,
    oldPrice: 320,
    rating: 4.9,
    reviewsCount: 64,
    category: "Keychains",
    tag: "Executive Heavy",
    contents: ["Solid Zinc Alloy Body", "Gunmetal Electroplating", "Dual 360-Swivel Split Rings", "Velvet Drawstring Pouch"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },

  // Badges
  {
    id: "prod-badge-1",
    name: "Magnetic Premium Brushed Name Badge",
    image: "https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=600&auto=format&fit=crop",
    description: "Scratch-resistant name badge using dual super-strength neodymium backing magnets.",
    price: 149,
    oldPrice: 200,
    rating: 4.7,
    reviewsCount: 135,
    category: "Badges",
    tag: "Executive",
    contents: ["Brushed Aluminium Plate", "Neodymium Multi-Mag Strip", "Protective Matte Finish Coating", "Custom Silk Screen Logo Support"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-badge-2",
    name: "Custom Gold Foil Enamel Lapel Pin",
    image: "https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=600&auto=format&fit=crop",
    description: "Gold plated custom die-cut corporate lapel pin filled with premium hard enamel colors.",
    price: 199,
    oldPrice: 299,
    rating: 4.9,
    reviewsCount: 82,
    category: "Badges",
    tag: "Elite Accessory",
    contents: ["24k Gold Plated Rim", "Oven-baked Hard Enamel", "Dual Safety Butterfly Clasp", "Velvet Pouch Packing"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },

  // Display Stands
  {
    id: "prod-stand-1",
    name: "Acrylic Counter Brochure Stand",
    image: "https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=600&auto=format&fit=crop",
    description: "Highly polished tabletop stand for display catalogs, brochures, or corporate menu flyers.",
    price: 899,
    oldPrice: 1100,
    rating: 4.7,
    reviewsCount: 22,
    category: "Display Stands",
    tag: "Utility",
    contents: ["100% Virgin Acrylic Sheet", "Polished Angled Backing", "Non-Slippery Flat Base", "Branding Plate Spacer"],
    isExclusive: false,
    isPersonalised: false,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "prod-stand-2",
    name: "Rotatable Menu & Table Talker",
    image: "https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=600&auto=format&fit=crop",
    description: "Premium rotatable display system combining a wooden base with vertical double-sided slide display frames.",
    price: 1299,
    oldPrice: 1599,
    rating: 4.8,
    reviewsCount: 41,
    category: "Display Stands",
    tag: "Premium Stand",
    contents: ["Varnished Oak Wood Base", "Double-Sided Frame Insert", "360-degree Ball-bearing Axis", "Custom Branding Engraving Plate"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: true
  },

  // Wedding & Events
  {
    id: "prod-wed-1",
    name: "The Shahi Shadi Velvet Trunk",
    image: "https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=600&auto=format&fit=crop",
    description: "A royal velvet trunk loaded with dry fruits, gourmet cookies, premium honey, and hand-painted greeting cards.",
    price: 7999,
    oldPrice: 9500,
    rating: 5.0,
    reviewsCount: 168,
    category: "Wedding & Events",
    tag: "Royal Collection",
    contents: ["Velvet Embroidered Trunk", "Iranian Pistachios (200g)", "Stuffed Dates Box (8 pcs)", "Natural Honey Vials", "Aromatic Scented Candle", "Hand-wax Card"],
    isExclusive: true,
    isPersonalised: true,
    isCouple: true,
    isLaunch: true,
    isJewellery: false,
    isDecor: true
  },
  {
    id: "prod-wed-2",
    name: "Artisan Mithai & Dry Fruit Chest",
    image: "https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=600&auto=format&fit=crop",
    description: "Elegant wooden partition box containing premium saffron-infused sweets and jumbo dry fruits.",
    price: 4500,
    oldPrice: 5200,
    rating: 4.9,
    reviewsCount: 84,
    category: "Wedding & Events",
    tag: "Traditional",
    contents: ["Handcrafted Partition Chest", "Kaju Katli Sweets Box", "Jumbo Cashew Nuts (150g)", "California Almonds (150g)", "Silver Plated Coins (2)"],
    isExclusive: false,
    isPersonalised: false,
    isCouple: true,
    isLaunch: false,
    isJewellery: false,
    isDecor: true
  },

  // Custom Packaging
  {
    id: "prod-pkg-1",
    name: "Gold-Embossed Rigid Box",
    image: "https://images.unsplash.com/photo-1512909006721-3d6018887383?q=80&w=600&auto=format&fit=crop",
    description: "Premium rigid card box with gold-foil border stamps, magnetic flaps, and satin interior padding.",
    price: 249,
    oldPrice: 350,
    rating: 4.8,
    reviewsCount: 195,
    category: "Custom Packaging",
    tag: "Customizable",
    contents: ["2mm Thick Solid Cardboard", "Soft Satin Fabric Cushioning", "Gold Foil Hot Stamping", "Magnetic Safety Snaps"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: false,
    isJewellery: false,
    isDecor: false
  },
  {
    id: "prod-pkg-2",
    name: "Luxury Textured Gift Paper Bag",
    image: "https://images.unsplash.com/photo-1512909006721-3d6018887383?q=80&w=600&auto=format&fit=crop",
    description: "Elegant heavy textured craft paper bag with twisted rope handles and customized brand printing.",
    price: 99,
    oldPrice: 150,
    rating: 4.7,
    reviewsCount: 220,
    category: "Custom Packaging",
    tag: "Eco Friendly",
    contents: ["250 GSM Textured Board", "Twisted Silk Handle Ropes", "Gusset Bottom Reinforcement", "Gold Foil Debossed Brand Name"],
    isExclusive: false,
    isPersonalised: true,
    isCouple: false,
    isLaunch: true,
    isJewellery: false,
    isDecor: false
  },
];

// --- RAKHI PRODUCTS DATABASE (Matching screenshot list & filter tags) ---
const RAKHI_PRODUCTS = [
  {
    id: "rakhi-1",
    name: "Bhaiya Bhabhi Coral Bloom Rakhi Set",
    image: "https://images.unsplash.com/photo-1621274798547-44e2ef3d686f?q=80&w=400&auto=format&fit=crop",
    description: "A stunning designer rakhi pair adorned with handcrafted coral thread blooms, delicate gold sequins, and premium pearl drops.",
    price: 749,
    rating: 4.9,
    reviewsCount: 47,
    category: "Bhaiya Bhabhi Rakhi",
    tag: "Bestseller"
  },
  {
    id: "rakhi-2",
    name: "Regal Pearl Bhaiya Bhabhi Rakhi Set",
    image: "https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?q=80&w=400&auto=format&fit=crop",
    description: "Exquisite set of two matching rakhis carrying authentic freshwater white pearls and intricate golden beadwork.",
    price: 399,
    rating: 4.8,
    reviewsCount: 29,
    category: "Bhaiya Bhabhi Rakhi",
    tag: "Popular"
  },
  {
    id: "rakhi-3",
    name: "The Little Cricketer Kids Rakhi",
    image: "https://images.unsplash.com/photo-1596464716127-f2a82984de30?q=80&w=400&auto=format&fit=crop",
    description: "Fun, vibrant children's rakhi featuring a miniature plastic cricket bat, ball, and soft braided red-yellow wrist bands.",
    price: 399,
    rating: 5.0,
    reviewsCount: 64,
    category: "Rakhi For Kids",
    tag: "Kids Special"
  },
  {
    id: "rakhi-4",
    name: "The Bal Ganesha Kids Rakhi",
    image: "https://images.unsplash.com/photo-1532634922-8fe0b757fb13?q=80&w=400&auto=format&fit=crop",
    description: "A soft, skin-friendly children's rakhi featuring a cute cartoon Bal Ganesha center crest with adjustable thread binds.",
    price: 279,
    rating: 4.7,
    reviewsCount: 18,
    category: "Rakhi For Kids",
    tag: "Kids Special"
  },
  {
    id: "rakhi-5",
    name: "Premium Rudraksha Single Rakhi",
    image: "https://images.unsplash.com/photo-1607344645866-009c320c5ab8?q=80&w=400&auto=format&fit=crop",
    description: "Traditional single wrist thread featuring a sacred five-faced Rudraksha seed framed by raw sandalwood beads.",
    price: 199,
    rating: 4.9,
    reviewsCount: 104,
    category: "Single Rakhi",
    tag: "Classic"
  },
  {
    id: "rakhi-6",
    name: "Elegant Sandalwood Single Rakhi",
    image: "https://images.unsplash.com/photo-1607344645866-009c320c5ab8?q=80&w=400&auto=format&fit=crop",
    description: "Fragrant premium sandalwood thread rakhi embellished with a central gold medallion and cotton thread ties.",
    price: 249,
    rating: 4.8,
    reviewsCount: 52,
    category: "Single Rakhi",
    tag: "Trending"
  },
  {
    id: "rakhi-7",
    name: "Classic Set of 2 Designer Rakhis",
    image: "https://images.unsplash.com/photo-1607344645866-009c320c5ab8?q=80&w=400&auto=format&fit=crop",
    description: "A double pack pack of matching designer threads adorned with sparkling crystal beads and hand-tied threads.",
    price: 499,
    rating: 4.6,
    reviewsCount: 38,
    category: "Set of 2",
    tag: "Value Pack"
  },
  {
    id: "rakhi-8",
    name: "Divine Ganesha & Om Set of 2 Rakhis",
    image: "https://images.unsplash.com/photo-1607344645866-009c320c5ab8?q=80&w=400&auto=format&fit=crop",
    description: "Pack of 2 auspicious spiritual rakhis featuring one Ganesha emblem and one Om symbol crafted in polished brass.",
    price: 450,
    rating: 4.9,
    reviewsCount: 71,
    category: "Set of 2",
    tag: "Trending"
  }
];

const PACKAGING_BOXES = [
  {
    id: "box-red",
    name: "Classic Crimson Keepsake Box",
    price: 499,
    image: "https://images.unsplash.com/photo-1512909006721-3d6018887383?q=80&w=400&auto=format&fit=crop",
    description: "Premium thick cardboard box styled in vibrant velvet red with a gold embossed bow lid."
  },
  {
    id: "box-leather",
    name: "Sophisticated Leather Chest",
    price: 1199,
    image: "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=400&auto=format&fit=crop",
    description: "Handcrafted vintage leather trunk with brass latches and elegant velvet-lined walls inside."
  },
  {
    id: "box-wood",
    name: "Rustic Pine Keepsake Box",
    price: 799,
    image: "https://images.unsplash.com/photo-1595079676339-1534801ad6cf?q=80&w=400&auto=format&fit=crop",
    description: "Fragrant natural pine wood box with smooth slides and custom laser-engraving accents."
  }
];

const FILLERS_ITEMS = [
  {
    id: "filler-1",
    name: "Belgian Dark Truffles (150g)",
    price: 599,
    category: "Chocolates",
    image: "https://images.unsplash.com/photo-1481391319762-47dff72954d4?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-2",
    name: "Salted Butter Caramel Truffles",
    price: 650,
    category: "Chocolates",
    image: "https://images.unsplash.com/photo-1548907040-4d42b52125ca?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-3",
    name: "Roasted Crunchy Almonds (200g)",
    price: 450,
    category: "Snacks",
    image: "https://images.unsplash.com/photo-1508061253366-f7da158b6d4f?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-4",
    name: "Organic Honey Wildflower Jar",
    price: 399,
    category: "Snacks",
    image: "https://images.unsplash.com/photo-1607344645866-009c320c5ab8?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-5",
    name: "Rosewater Earl Grey Loose Tea",
    price: 499,
    category: "Beverage",
    image: "https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-6",
    name: "French Roast Coffee Beans (250g)",
    price: 550,
    category: "Beverage",
    image: "https://images.unsplash.com/photo-1447933601403-0c6688de566e?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-7",
    name: "Aromatic Soy Wax Candle (Lavender)",
    price: 699,
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1603006905003-be475563bc59?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-8",
    name: "Himalayan Pink Bath Salt Tube",
    price: 399,
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?q=80&w=200&auto=format&fit=crop"
  },
  {
    id: "filler-9",
    name: "Handcrafted Ceramic Gold-Rimmed Mug",
    price: 499,
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=200&auto=format&fit=crop"
  }
];

// --- APP GLOBAL STATE ---

let cart = JSON.parse(localStorage.getItem("taupha_cart")) || [];
let currentSlideIndex = 0;
let slideInterval;

// BYO personalizer states
let byoSelectedBox = null;
let byoSelectedItems = [];
let byoCard = { to: "", message: "", from: "", design: "red-gold" };
let byoBuilderStep = 1;

// Checkout Wizard States
let checkoutStep = 1;
let checkoutSelectedDate = null;

// --- INITIALIZATION ---

document.addEventListener("DOMContentLoaded", () => {
  // Inject Mobile Menu Toggle Button (Hamburger)
  const headerLeft = document.querySelector(".header-left");
  if (headerLeft && !document.getElementById("mobileMenuToggleBtn")) {
    const toggleBtn = document.createElement("button");
    toggleBtn.id = "mobileMenuToggleBtn";
    toggleBtn.className = "mobile-menu-toggle";
    toggleBtn.setAttribute("title", "Open Navigation Menu");
    toggleBtn.innerHTML = `<i data-lucide="menu"></i>`;
    headerLeft.insertBefore(toggleBtn, headerLeft.firstChild);
  }

  // Inject Mobile Navigation Drawer
  if (!document.getElementById("mobileNavDrawerOverlay")) {
    const drawerOverlay = document.createElement("div");
    drawerOverlay.id = "mobileNavDrawerOverlay";
    drawerOverlay.className = "mobile-nav-drawer-overlay";
    drawerOverlay.innerHTML = `
      <div class="mobile-nav-drawer">
        <div class="mobile-nav-drawer-header">
          <a href="index.html" class="mobile-drawer-logo">
            <img src="logo.svg" alt="Taupha Logo">
          </a>
          <button class="mobile-drawer-close-btn" id="mobileDrawerCloseBtn" title="Close Menu">
            <i data-lucide="x"></i>
          </button>
        </div>
        <div class="mobile-nav-drawer-body">
          <!-- Mobile Drawer Search Bar -->
          <div class="mobile-drawer-search" style="margin-bottom: 20px; position: relative;">
            <input type="text" id="mobileSearchInput" placeholder="Search Gifts..." style="width: 100%; padding: 10px 40px 10px 15px; border-radius: 20px; border: 1px solid #ebdcb8; background: #fff; font-family: inherit; font-size: 13px;">
            <i data-lucide="search" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: var(--charcoal-muted); pointer-events: none;"></i>
          </div>
          
          <ul class="mobile-drawer-menu">
            <!-- Mobile Cart/Enquiry List Link -->
            <li style="border-bottom: 1px solid #ebdcb8; padding-bottom: 10px; margin-bottom: 5px;">
              <a href="#" id="mobileDrawerCartBtn" style="color: var(--primary-red); background: rgba(227, 6, 19, 0.03);">
                <i data-lucide="shopping-bag"></i> Your Enquiry List (<span class="mobile-cart-count">0</span>)
              </a>
            </li>
            <li style="background: rgba(184, 134, 11, 0.08); border-radius: 6px;"><a href="diaries.html" style="color: var(--primary-red); font-weight: 700;"><i data-lucide="book"></i> Diaries &amp; Planners</a></li>
            <li style="background: rgba(184, 134, 11, 0.08); border-radius: 6px;"><a href="keychains.html" style="color: var(--primary-red); font-weight: 700;"><i data-lucide="key"></i> Keychains</a></li>
            <li style="background: rgba(184, 134, 11, 0.08); border-radius: 6px;"><a href="card-holders.html" style="color: var(--primary-red); font-weight: 700;"><i data-lucide="credit-card"></i> Card Holders</a></li>
            <li><a href="corporate.html"><i data-lucide="package"></i> 3-in-1 Corporate Combos</a></li>
            <li><a href="about.html#past-work"><i data-lucide="award"></i> Our Past Work</a></li>
            <li><a href="about.html#clients"><i data-lucide="users"></i> Our Clients</a></li>
            <li><a href="about.html"><i data-lucide="info"></i> About Us</a></li>
            <li><a href="contact.html"><i data-lucide="mail"></i> Contact Us</a></li>
          </ul>
          <div class="mobile-drawer-footer">
            <button class="btn-primary" style="width: 100%; margin-bottom: 20px;" onclick="window.location.href='corporate.html'">Bulk Gifting Enquiry</button>
            <div class="mobile-drawer-contact">
              <p style="margin-bottom: 8px;"><a href="tel:+918103078011" style="display: flex; align-items: center; gap: 8px; color: var(--charcoal-light);"><i data-lucide="phone" style="width: 14px; height: 14px;"></i> +91 81030 78011</a></p>
              <p style="margin-bottom: 8px;"><a href="https://wa.me/919340873131" style="display: flex; align-items: center; gap: 8px; color: var(--charcoal-light);"><i data-lucide="message-square" style="width: 14px; height: 14px;"></i> WhatsApp: +91 93408 73131</a></p>
              <p style="margin-bottom: 8px;"><a href="https://www.instagram.com/taupha?utm_source=qr" target="_blank" style="display: flex; align-items: center; gap: 8px; color: var(--charcoal-light);"><i class="fa-brands fa-instagram" style="font-size: 14px; color: #E1306C;"></i> Instagram: @taupha</a></p>
            </div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(drawerOverlay);

    // Toggle Drawer logic
    const mobileToggle = document.getElementById("mobileMenuToggleBtn");
    const mobileClose = document.getElementById("mobileDrawerCloseBtn");
    if (mobileToggle) {
      mobileToggle.addEventListener("click", () => {
        drawerOverlay.classList.add("open");
      });
    }
    if (mobileClose) {
      mobileClose.addEventListener("click", () => {
        drawerOverlay.classList.remove("open");
      });
    }
    drawerOverlay.addEventListener("click", (e) => {
      if (e.target.id === "mobileNavDrawerOverlay") {
        drawerOverlay.classList.remove("open");
      }
    });

    // Mobile Search Bar Trigger
    const mobileSearchInput = document.getElementById("mobileSearchInput");
    if (mobileSearchInput) {
      mobileSearchInput.addEventListener("keyup", (e) => {
        if (e.key === "Enter" && mobileSearchInput.value.trim() !== "") {
          drawerOverlay.classList.remove("open");
          const query = mobileSearchInput.value.trim().toLowerCase();
          if (query.includes("diar") || query.includes("planner") || query.includes("notebook")) {
            window.location.href = "diaries.html";
          } else if (query.includes("keychain") || query.includes("key ring") || query.includes("keyring")) {
            window.location.href = "keychains.html";
          } else if (query.includes("card") || query.includes("wallet") || query.includes("holder")) {
            window.location.href = "card-holders.html";
          } else {
            window.location.href = `curated.html?search=${encodeURIComponent(mobileSearchInput.value.trim())}`;
          }
        }
      });
    }

    // Mobile Drawer Cart Open Trigger
    const mobileDrawerCartBtn = document.getElementById("mobileDrawerCartBtn");
    if (mobileDrawerCartBtn) {
      mobileDrawerCartBtn.addEventListener("click", (e) => {
        e.preventDefault();
        drawerOverlay.classList.remove("open");
        toggleCartDrawer();
      });
    }
  }

  // Desktop Header Search Input Trigger
  const searchInput = document.getElementById("searchInput");
  if (searchInput) {
    searchInput.addEventListener("keyup", (e) => {
      if (e.key === "Enter" && searchInput.value.trim() !== "") {
        const query = searchInput.value.trim().toLowerCase();
        if (query.includes("diar") || query.includes("planner") || query.includes("notebook")) {
          window.location.href = "diaries.html";
        } else if (query.includes("keychain") || query.includes("key ring") || query.includes("keyring")) {
          window.location.href = "keychains.html";
        } else if (query.includes("card") || query.includes("wallet") || query.includes("holder")) {
          window.location.href = "card-holders.html";
        } else {
          window.location.href = `curated.html?search=${encodeURIComponent(searchInput.value.trim())}`;
        }
      }
    });
  }

  // Rebrand order labels to enquiries
  document.querySelectorAll(".cart-drawer-title").forEach(el => el.innerText = "Your Enquiry List");
  document.querySelectorAll("#checkoutLaunchBtn").forEach(btn => {
    btn.innerHTML = `Proceed to Enquiry <i data-lucide="arrow-right"></i>`;
  });
  document.querySelectorAll("#cartToggleBtn").forEach(btn => {
    btn.title = "Enquiry List";
  });

  // Navigation Menu Link Click router (Physical Pages redirection)
  document.querySelectorAll(".nav-link").forEach(link => {
    link.addEventListener("click", (e) => {
      const targetPage = link.getAttribute("data-page");
      if (targetPage) {
        e.preventDefault();
        switchPage(targetPage);
      }
    });
  });

  // Home Page slider dots clicks
  const heroSlider = document.querySelector(".hero-slider");
  if (heroSlider) {
    startHeroAutoplay();
    // Pause autoplay on mouse enter, resume on mouse leave
    heroSlider.addEventListener("mouseenter", stopHeroAutoplay);
    heroSlider.addEventListener("mouseleave", startHeroAutoplay);
  }

  // Catalog category filter tab clicks (On curated.html)
  const categoryTabs = document.getElementById("catalogCategoryTabs");
  if (categoryTabs) {
    document.querySelectorAll("#catalogCategoryTabs .tab-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        document.querySelectorAll("#catalogCategoryTabs .tab-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const category = btn.getAttribute("data-category");
        renderCatalogGrid(category);
      });
    });
  }

  // Catalog sort selection handler
  const priceSort = document.getElementById("priceSortSelect");
  if (priceSort) {
    priceSort.addEventListener("change", (e) => {
      const activeCategory = document.querySelector("#catalogCategoryTabs .tab-btn.active").getAttribute("data-category");
      renderCatalogGrid(activeCategory, e.target.value);
    });
  }

  // Rakhi Online category filter pills (On raksha-bandhan.html)
  const rakhiChips = document.querySelectorAll(".rakhi-pill-chip");
  if (rakhiChips.length > 0) {
    rakhiChips.forEach(chip => {
      chip.addEventListener("click", () => {
        rakhiChips.forEach(c => c.classList.remove("active"));
        chip.classList.add("active");
        const category = chip.getAttribute("data-category");
        const sortBy = document.getElementById("rakhiSortSelect").value;
        renderRakhiCatalogGrid(category, sortBy);
      });
    });
  }

  // Rakhi Page sort selector
  const rakhiSort = document.getElementById("rakhiSortSelect");
  if (rakhiSort) {
    rakhiSort.addEventListener("change", (e) => {
      const activeChip = document.querySelector(".rakhi-pill-chip.active");
      const category = activeChip ? activeChip.getAttribute("data-category") : "All";
      renderRakhiCatalogGrid(category, e.target.value);
    });
  }

  // Builder Item Category chips (On byo.html)
  const fillerChips = document.getElementById("builderFillerCategoryChips");
  if (fillerChips) {
    document.querySelectorAll("#builderFillerCategoryChips .filter-chip").forEach(chip => {
      chip.addEventListener("click", () => {
        document.querySelectorAll("#builderFillerCategoryChips .filter-chip").forEach(c => c.classList.remove("active"));
        chip.classList.add("active");
        const fcategory = chip.getAttribute("data-fcategory");
        renderBuilderFillersGrid(fcategory);
      });
    });
  }

  // Builder card design template choice (On byo.html)
  const cardStyles = document.getElementById("cardStylesSelection");
  if (cardStyles) {
    document.querySelectorAll("#cardStylesSelection .card-style-option").forEach(cardOpt => {
      cardOpt.addEventListener("click", () => {
        document.querySelectorAll("#cardStylesSelection .card-style-option").forEach(c => c.classList.remove("selected"));
        cardOpt.classList.add("selected");
        byoCard.design = cardOpt.getAttribute("data-cardid");
      });
    });

    // Card text fields listeners
    document.getElementById("cardTo").addEventListener("input", (e) => { byoCard.to = e.target.value; });
    document.getElementById("cardMessage").addEventListener("input", (e) => { byoCard.message = e.target.value; });
    document.getElementById("cardFrom").addEventListener("input", (e) => { byoCard.from = e.target.value; });
  }

  // Home Section 4: Best Seller Tab link clicks (On index.html)
  const bestSellerTab = document.getElementById("bestSellerTabSelectionBar");
  if (bestSellerTab) {
    document.querySelectorAll("#bestSellerTabSelectionBar .home-tab-link").forEach(tab => {
      tab.addEventListener("click", () => {
        document.querySelectorAll("#bestSellerTabSelectionBar .home-tab-link").forEach(t => t.classList.remove("active"));
        tab.classList.add("active");
        const filter = tab.getAttribute("data-filter");
        renderHomeTabbedGrids("bestSeller", filter);
      });
    });
  }

  // Home Section 5: Signature Picks Tab link clicks (On index.html)
  const signaturePicksTab = document.getElementById("signaturePicksTabSelectionBar");
  if (signaturePicksTab) {
    document.querySelectorAll("#signaturePicksTabSelectionBar .home-tab-link").forEach(tab => {
      tab.addEventListener("click", () => {
        document.querySelectorAll("#signaturePicksTabSelectionBar .home-tab-link").forEach(t => t.classList.remove("active"));
        tab.classList.add("active");
        const filter = tab.getAttribute("data-filter");
        renderHomeTabbedGrids("signature", filter);
      });
    });
  }

  // Cart drawer triggers
  const cartToggleBtn = document.getElementById("cartToggleBtn");
  if (cartToggleBtn) cartToggleBtn.addEventListener("click", toggleCartDrawer);
  const cartCloseBtn = document.getElementById("cartCloseBtn");
  if (cartCloseBtn) cartCloseBtn.addEventListener("click", toggleCartDrawer);
  const cartDrawerOverlay = document.getElementById("cartDrawerOverlay");
  if (cartDrawerOverlay) {
    cartDrawerOverlay.addEventListener("click", (e) => {
      if (e.target.id === "cartDrawerOverlay") toggleCartDrawer();
    });
  }

  // Checkout modal triggers
  const checkoutLaunchBtn = document.getElementById("checkoutLaunchBtn");
  if (checkoutLaunchBtn) checkoutLaunchBtn.addEventListener("click", launchCheckoutWizard);
  const checkoutCloseBtn = document.getElementById("checkoutCloseBtn");
  if (checkoutCloseBtn) checkoutCloseBtn.addEventListener("click", closeCheckoutWizard);
  const checkoutModalOverlay = document.getElementById("checkoutModalOverlay");
  if (checkoutModalOverlay) {
    checkoutModalOverlay.addEventListener("click", (e) => {
      if (e.target.id === "checkoutModalOverlay") closeCheckoutWizard();
    });
  }

  // Product detail modal triggers
  const productDetailCloseBtn = document.getElementById("productDetailCloseBtn");
  if (productDetailCloseBtn) productDetailCloseBtn.addEventListener("click", closeProductDetail);
  const productDetailModalOverlay = document.getElementById("productDetailModalOverlay");
  if (productDetailModalOverlay) {
    productDetailModalOverlay.addEventListener("click", (e) => {
      if (e.target.id === "productDetailModalOverlay") closeProductDetail();
    });
  }

  // Interactive FAQ accordions
  const faqHeaders = document.querySelectorAll(".faq-header");
  faqHeaders.forEach(header => {
    header.addEventListener("click", () => {
      const content = header.nextElementSibling;
      const icon = header.querySelector("[data-lucide='chevron-down']");

      faqHeaders.forEach(otherHeader => {
        if (otherHeader !== header) {
          const otherContent = otherHeader.nextElementSibling;
          const otherIcon = otherHeader.querySelector("[data-lucide='chevron-down']");
          if (otherContent) otherContent.style.maxHeight = null;
          if (otherIcon) otherIcon.style.transform = "rotate(0deg)";
        }
      });

      if (content.style.maxHeight) {
        content.style.maxHeight = null;
        if (icon) icon.style.transform = "rotate(0deg)";
      } else {
        content.style.maxHeight = content.scrollHeight + "px";
        if (icon) icon.style.transform = "rotate(180deg)";
      }
    });
  });

  // Corporate inquiry form submission - Linked to Laravel Backend Database & WhatsApp
  const corpForm = document.getElementById("corpInquiryForm");
  if (corpForm) {
    corpForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const formData = new FormData(corpForm);
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      if (csrfToken && !formData.has('_token')) {
        formData.append('_token', csrfToken);
      }

      const name = formData.get('name') || '';
      const phone = formData.get('phone') || '';
      const email = formData.get('email') || '';
      const location = formData.get('location') || '';
      const company = formData.get('company_name') || formData.get('company') || '';
      const productName = formData.get('product_name') || document.getElementById('corpProductInput')?.value || document.getElementById('corpModalName')?.innerText || 'Custom Corporate Gift';
      const category = formData.get('category') || document.getElementById('corpModalCategory')?.innerText || 'Corporate Gifting';
      const quantity = formData.get('quantity') || '';
      const budget = formData.get('budget') || '';
      const message = formData.get('message') || '';

      // Format WhatsApp message (matching Screenshot 2 format exactly!)
      let waMsg = `❖ *NEW INQUIRY - TAUPHA BOUTIQUE*\n`;
      waMsg += `*Customer Name:* ${name}\n`;
      waMsg += `*Mobile No:* ${phone}\n`;
      if (email) waMsg += `*Email:* ${email}\n`;
      if (location) waMsg += `*Location:* ${location}\n`;
      if (company) waMsg += `*Company / Org:* ${company}\n`;
      waMsg += `*Product / Project Details:* ${productName}\n`;
      waMsg += `*Category:* ${category}\n`;
      if (quantity) waMsg += `*Estimated Quantity:* ${quantity}\n`;
      if (budget) waMsg += `*Budget per Unit:* ${budget}\n`;
      if (message) waMsg += `*Requirement Details:* ${message}\n`;

      const waText = encodeURIComponent(waMsg);
      const waUrl = `https://wa.me/919340873131?text=${waText}`;

      fetch('/inquiry', {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrfToken || ''
        },
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        corpForm.reset();
        closeCorporateModal();
        window.open(waUrl, '_blank');
      })
      .catch(err => {
        console.error('Inquiry submission error:', err);
        corpForm.reset();
        closeCorporateModal();
        window.open(waUrl, '_blank');
      });
    });
  }

  // Close corporate modal when clicking on the background overlay
  const corpOverlay = document.getElementById("corporateInquiryModalOverlay");
  if (corpOverlay) {
    corpOverlay.addEventListener("click", (e) => {
      if (e.target.id === "corporateInquiryModalOverlay") {
        closeCorporateModal();
      }
    });
  }

  // --- RUN SPECIFIC RENDERERS BASED ON THE ACTIVE HTML FILENAME ---
  const path = window.location.pathname;
  let pageName = path.substring(path.lastIndexOf('/') + 1);
  if (pageName && !pageName.includes('.')) {
    pageName += '.html';
  }

  if (pageName === "" || pageName === "index.html") {
    renderHomeCuratedScroll();
    renderHomeTabbedGrids("bestSeller", "Exclusive");
    renderHomeTabbedGrids("signature", "Launches");
  } else if (pageName === "curated.html" || pageName === "curated" || path.includes("/curated")) {
    const urlParams = new URLSearchParams(window.location.search);
    const categoryParam = urlParams.get('category');
    const searchParam = urlParams.get('search');
    const subcat = urlParams.get('subcat');

    if (categoryParam) {
      renderCatalogGrid(categoryParam);
      const targetTab = document.querySelector(`#catalogCategoryTabs .tab-btn[data-category="${categoryParam}"]`);
      if (targetTab) {
        document.querySelectorAll("#catalogCategoryTabs .tab-btn").forEach(b => b.classList.remove("active"));
        targetTab.classList.add("active");
      }
    } else if (searchParam) {
      renderSearchCatalogGrid(searchParam);
    } else if (subcat) {
      renderCatalogGrid("All");
      setTimeout(() => {
        filterBySubcategory(subcat);
      }, 50);
    } else {
      renderCatalogGrid("All");
    }
  } else if (pageName === "diaries.html") {
    renderFilteredCollectionPage("Diaries", "Premium Executive Diaries & Planners");
  } else if (pageName === "card-holders.html") {
    renderFilteredCollectionPage("Card Holders", "Bespoke Luxury Card Holders & Wallets");
  } else if (pageName === "keychains.html") {
    renderFilteredCollectionPage("Keychains", "Custom Engraved Keychains");
  } else if (pageName === "byo.html") {
    renderBuilderBoxesGrid();
    renderBuilderFillersGrid("All");
    updateBuilderSummary();
  } else if (pageName === "raksha-bandhan.html") {
    renderRakhiCatalogGrid("All", "default");
  } else if (pageName === "international-rakhi.html") {
    renderFilteredCollectionPage("Gourmet", "International Rakhi Hampers");
  } else if (pageName === "celebrity-hampers.html") {
    renderFilteredCollectionPage("Gourmet", "Celebrity Trunks & Hampers");
  } else if (pageName === "birthdays.html") {
    renderFilteredCollectionPage("Celebrations", "Birthday Gifting Specials");
  } else if (pageName === "anniversary.html") {
    renderFilteredCollectionPage("Celebrations", "Wedding & Anniversary Chests");
  } else if (pageName === "best-sellers.html") {
    renderFilteredCollectionPage("Gourmet", "Bestselling Premium Chests");
  } else if (pageName === "more-gifts.html") {
    renderFilteredCollectionPage("Wellness", "Decor, Jewellery & Lifestyle Gifts");
  } else if (pageName === "jute-bags.html") {
    renderFilteredCollectionPage("Jute Bags", "Customized Jute Bags");
  } else if (pageName === "bottles-tumblers.html") {
    renderFilteredCollectionPage("Bottles & Tumblers", "Personalized Bottles & Tumblers");
  } else if (pageName === "acrylic-products.html") {
    renderFilteredCollectionPage("Acrylic Products", "Premium Acrylic Creations");
  } else if (pageName === "wooden-products.html") {
    renderFilteredCollectionPage("Wooden Products", "Handcrafted Wooden Collections");
  } else if (pageName === "badges.html") {
    renderFilteredCollectionPage("Badges", "Corporate Name Badges & Pins");
  } else if (pageName === "display-stands.html") {
    renderFilteredCollectionPage("Display Stands", "Custom Display Stands");
  } else if (pageName === "wedding-event-gifts.html") {
    renderFilteredCollectionPage("Wedding & Events", "Wedding & Event Gifting");
  } else if (pageName === "custom-packaging.html") {
    renderFilteredCollectionPage("Custom Packaging", "Bespoke Custom Packaging");
  } else if (pageName === "client-gifting.html" || pageName === "client-gifting") {
    renderFilteredCollectionPage("Gourmet", "Client & Business Appreciation");
  } else if (pageName === "chocolates.html" || pageName === "chocolates") {
    renderFilteredCollectionPage("Gourmet", "Luxury Chocolates & Truffles");
  } else if (pageName === "cakes.html" || pageName === "cakes") {
    renderFilteredCollectionPage("Gourmet", "Premium Corporate Cakes");
  } else if (pageName === "employee-appreciation.html" || pageName === "employee-appreciation") {
    renderFilteredCollectionPage("Gourmet", "Employee Appreciation Gifts");
  } else if (pageName === "employee-gifts.html" || pageName === "employee-gifts") {
    renderFilteredCollectionPage("Celebrations", "Employee Milestones & Birthdays");
  } else if (pageName === "flowers.html" || pageName === "flowers") {
    renderFilteredCollectionPage("Wellness", "Corporate Floral Collections");
  } else if (pageName === "germany.html" || pageName === "germany") {
    renderFilteredCollectionPage("Gourmet", "Send Corporate Gifts to Germany");
  } else if (pageName === "hampers.html" || pageName === "hampers") {
    renderFilteredCollectionPage("Gourmet", "Curated Luxury Hampers");
  }

  updateCartBadge();
  lucide.createIcons();
});

// --- PHYSICAL PAGES ROUTER ---

function switchPage(pageId) {
  if (pageId === "home" || pageId === "index") {
    window.location.href = "index.html";
  } else {
    window.location.href = `${pageId}.html`;
  }
}

function switchPageWithFilter(pageId, categoryFilter) {
  if (pageId === "curated") {
    // Redirect to the separate collection page directly
    if (categoryFilter === "Celebrations") {
      window.location.href = "birthdays.html";
    } else if (categoryFilter === "Gourmet") {
      window.location.href = "best-sellers.html";
    } else if (categoryFilter === "Sweets") {
      window.location.href = "raksha-bandhan.html";
    } else {
      window.location.href = "more-gifts.html";
    }
  } else {
    window.location.href = `${pageId}.html`;
  }
}

// --- HERO SLIDER ---

function startHeroAutoplay() {
  stopHeroAutoplay();
  slideInterval = setInterval(() => {
    currentSlide(currentSlideIndex + 1);
  }, 5000);
}

function stopHeroAutoplay() {
  if (slideInterval) clearInterval(slideInterval);
}

function currentSlide(index) {
  const slides = document.querySelectorAll(".slide");
  const dots = document.querySelectorAll(".slider-dot");
  if (slides.length === 0) return;

  slides[currentSlideIndex].classList.remove("active");
  dots[currentSlideIndex].classList.remove("active");

  currentSlideIndex = (index + slides.length) % slides.length;

  slides[currentSlideIndex].classList.add("active");
  dots[currentSlideIndex].classList.add("active");
}

// --- SCROLL GRID CAROUSELS ---

function scrollSectionGrid(selector, delta) {
  const container = document.querySelector(selector);
  if (container) {
    container.scrollLeft += delta;
  }
}

// --- HOME PAGE PREVIEWS ---

function renderHomeCuratedScroll() {
  const scrollContainer = document.getElementById("homeCuratedHampersScroll");
  if (!scrollContainer) return;
  scrollContainer.innerHTML = "";

  PRE_CURATED_HAMPERS.slice(0, 6).forEach(hamper => {
    const card = document.createElement("div");
    card.className = "product-card";
    card.style.minWidth = "300px";
    card.style.flex = "0 0 300px";
    if (hamper.price > 4500) card.classList.add("premium-glow");

    card.innerHTML = `
      <div class="product-image-wrapper" onclick="openProductDetail('${hamper.id}')" style="cursor: pointer;">
        <img src="${hamper.image}" alt="${hamper.name}">
      </div>
      <div class="product-info" style="text-align: center; padding: 15px 10px;">
        <h3 class="product-title" onclick="openProductDetail('${hamper.id}')" style="cursor: pointer; font-size: 15px; margin-bottom: 0;">${hamper.name}</h3>
      </div>
    `;
    scrollContainer.appendChild(card);
  });
}

function renderHomeTabbedGrids(sectionType, filter) {
  let grid, filteredList;

  if (sectionType === "bestSeller") {
    grid = document.getElementById("bestSellersTabbedGrid");
    if (!grid) return;

    if (filter === "Exclusive") {
      filteredList = PRE_CURATED_HAMPERS.filter(h => h.isExclusive);
    } else if (filter === "Personalised") {
      filteredList = PRE_CURATED_HAMPERS.filter(h => h.isPersonalised);
    } else {
      filteredList = PRE_CURATED_HAMPERS.filter(h => h.isCouple);
    }
  } else {
    grid = document.getElementById("signaturePicksTabbedGrid");
    if (!grid) return;

    if (filter === "Launches") {
      filteredList = PRE_CURATED_HAMPERS.filter(h => h.isLaunch);
    } else if (filter === "Jewellery") {
      filteredList = PRE_CURATED_HAMPERS.filter(h => h.isJewellery);
    } else {
      filteredList = PRE_CURATED_HAMPERS.filter(h => h.isDecor);
    }
  }

  grid.innerHTML = "";
  filteredList.slice(0, 4).forEach(hamper => {
    grid.appendChild(createProductCardElement(hamper));
  });

  lucide.createIcons();
}

// --- DYNAMIC CATALOG (curated.html) ---

function renderCatalogGrid(category = "All", sortBy = "default") {
  const grid = document.getElementById("catalogProductsGrid");
  if (!grid) return;
  grid.innerHTML = "";

  let filtered = [...PRE_CURATED_HAMPERS];
  if (category !== "All") {
    filtered = filtered.filter(h => h.category === category);
  }

  if (sortBy === "low-high") {
    filtered.sort((a, b) => a.price - b.price);
  } else if (sortBy === "high-low") {
    filtered.sort((a, b) => b.price - a.price);
  }

  filtered.forEach(hamper => {
    grid.appendChild(createProductCardElement(hamper));
  });
  lucide.createIcons();
}

function renderSearchCatalogGrid(query) {
  const grid = document.getElementById("catalogProductsGrid");
  if (!grid) return;
  grid.innerHTML = "";

  const titleEl = document.querySelector(".section-title");
  if (titleEl) titleEl.innerHTML = `Search Results for "${query}"`;

  const q = query.toLowerCase();
  const filtered = PRE_CURATED_HAMPERS.filter(h =>
    h.name.toLowerCase().includes(q) ||
    h.description.toLowerCase().includes(q) ||
    h.category.toLowerCase().includes(q) ||
    (h.tag && h.tag.toLowerCase().includes(q))
  );

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
        <i data-lucide="search-x" style="width: 48px; height: 48px; color: var(--charcoal-muted); margin-bottom: 15px; display: inline-block;"></i>
        <h3 style="font-family: var(--font-serif); font-size: 24px; margin-bottom: 10px; color: var(--charcoal-dark);">No gifts found matching "${query}"</h3>
        <p style="color: var(--charcoal-muted); margin-bottom: 25px;">Explore our signature core collection pillars:</p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
          <a href="diaries.html" class="btn-primary">Diaries &amp; Planners</a>
          <a href="keychains.html" class="btn-primary">Keychains</a>
          <a href="card-holders.html" class="btn-primary">Card Holders</a>
          <a href="corporate.html" class="btn-gold">3-in-1 Combo Sets</a>
        </div>
      </div>
    `;
  } else {
    filtered.forEach(hamper => {
      grid.appendChild(createProductCardElement(hamper));
    });
  }
  lucide.createIcons();
}

function filterBySubcategory(subcat) {
  const grid = document.getElementById("catalogProductsGrid");
  if (!grid) return;

  const section = document.getElementById("catalogProductsSection");
  if (section) {
    section.scrollIntoView({ behavior: "smooth" });
  } else {
    grid.scrollIntoView({ behavior: "smooth" });
  }

  let allProducts = [...PRE_CURATED_HAMPERS];

  // Restrict pool of products if subcat belongs to specific categories to prevent general keywords
  // (like 'box', 'tray', 'classic', 'bottle') from matching generic chocolate/gourmet hampers.
  const lowerSubcat = subcat.toLowerCase();
  const juteSubcats = ['jute totes', 'shopping bags', 'office bags', 'designer bags', 'gift pouches'];
  const drinkwareSubcats = ['insulated flasks', 'travel tumblers', 'office bottles', 'gift sets', 'customized drinkware'];
  const acrylicSubcats = ['acrylic organizers', 'acrylic trophies', 'acrylic display', 'acrylic gifts', 'customized acrylic'];
  const woodenSubcats = ['wooden organizers', 'wooden boxes', 'wooden kitchenware', 'wooden diaries', 'customized wooden'];
  const keychainSubcats = ['leather keychains', 'metal keychains', 'acrylic keychains', 'wooden keychains', 'utility keychains'];
  const badgeSubcats = ['corporate badges', 'button badges', 'lapel pins', 'event badges', 'customized badges'];
  const standSubcats = ['acrylic stands', 'wooden stands', 'metal stands', 'tabletop stands', 'customized stands'];
  const weddingSubcats = ['wedding boxes', 'return gifts', 'wedding hampers', 'festive gifts', 'bespoke hampers'];
  const packagingSubcats = ['rigid boxes', 'paper bags', 'shipping boxes', 'eco packaging', 'custom sleeves'];

  if (juteSubcats.includes(lowerSubcat) || lowerSubcat.includes('jute')) {
    allProducts = allProducts.filter(p => p.category === 'Jute Bags');
  } else if (drinkwareSubcats.includes(lowerSubcat) || lowerSubcat.includes('bottle') || lowerSubcat.includes('tumbler') || lowerSubcat.includes('flask') || lowerSubcat.includes('mug')) {
    allProducts = allProducts.filter(p => p.category === 'Bottles & Tumblers');
  } else if (acrylicSubcats.includes(lowerSubcat) || lowerSubcat.includes('acrylic')) {
    allProducts = allProducts.filter(p => p.category === 'Acrylic Products');
  } else if (woodenSubcats.includes(lowerSubcat) || lowerSubcat.includes('wooden') || lowerSubcat.includes('rosewood') || lowerSubcat.includes('mahogany') || lowerSubcat.includes('birchwood')) {
    allProducts = allProducts.filter(p => p.category === 'Wooden Products');
  } else if (keychainSubcats.includes(lowerSubcat) || (lowerSubcat.includes('keychain') && !lowerSubcat.includes('acrylic') && !lowerSubcat.includes('wooden'))) {
    allProducts = allProducts.filter(p => p.category === 'Keychains');
  } else if (badgeSubcats.includes(lowerSubcat) || lowerSubcat.includes('badge') || (lowerSubcat.includes('pin') && !lowerSubcat.includes('pen'))) {
    allProducts = allProducts.filter(p => p.category === 'Badges');
  } else if (standSubcats.includes(lowerSubcat) || (lowerSubcat.includes('stand') && !lowerSubcat.includes('organizer') && !lowerSubcat.includes('calendar') && !lowerSubcat.includes('sleeve'))) {
    allProducts = allProducts.filter(p => p.category === 'Display Stands');
  } else if (weddingSubcats.includes(lowerSubcat) || lowerSubcat.includes('wedding') || lowerSubcat.includes('shagun') || lowerSubcat.includes('pooja') || lowerSubcat.includes('celebration')) {
    allProducts = allProducts.filter(p => p.category === 'Wedding & Events');
  } else if (packagingSubcats.includes(lowerSubcat) || lowerSubcat.includes('packaging') || lowerSubcat.includes('mailer') || lowerSubcat.includes('rigid') || (lowerSubcat.includes('bag') && !lowerSubcat.includes('jute') && !lowerSubcat.includes('tote') && !lowerSubcat.includes('shopper') && !lowerSubcat.includes('office') && !lowerSubcat.includes('designer') && !lowerSubcat.includes('pouch'))) {
    allProducts = allProducts.filter(p => p.category === 'Custom Packaging');
  }

  let filtered = [];

  // Special handling for pricing subcategories
  if (subcat === 'Under INR 500' || subcat === 'Under 500') {
    filtered = allProducts.filter(p => p.price <= 500);
  } else if (subcat === 'Under INR 1000' || subcat === 'Under 1000') {
    filtered = allProducts.filter(p => p.price <= 1000);
  } else if (subcat === 'Under INR 2000' || subcat === 'Under 2000') {
    filtered = allProducts.filter(p => p.price <= 2000);
  } else {
    const keywordMap = {
      'Chocolate': ['chocolate', 'truffle', 'cocoa'],
      'Snacks': ['snack', 'nut', 'pistachio', 'almond', 'seed', 'cracker', 'cheese', 'gourmet'],
      'Sweets': ['sweet', 'mithai', 'saffron', 'truffle', 'bakery'],
      'Dry Cake': ['cake', 'biscotti', 'cookie', 'wafer'],
      'Beverages': ['tea', 'coffee', 'cider', 'brew', 'beverage'],
      'Home Fragrances': ['fragrance', 'lavender', 'spa', 'zen', 'diffuser', 'candle', 'aroma'],
      'Candles & Diya': ['candle', 'diya', 'decor', 'tray', 'zen'],
      'Photo frames': ['frame', 'photo', 'keepsake'],
      'Drinkware & Tiffins': ['bottle', 'flask', 'tumbler', 'mug', 'cup', 'drinkware'],
      'Barware': ['barware', 'decanter', 'wine', 'glass', 'cider'],
      'Crockery': ['platter', 'tray', 'plate', 'bowl', 'crockery'],
      'Edible': ['gourmet', 'chocolate', 'cookie', 'sweet', 'nut', 'tea', 'coffee', 'fruit'],
      'Utility': ['lamp', 'clock', 'utility', 'keychain', 'flask', 'bottle', 'organizer'],
      'Office': ['organizer', 'desktop', 'stand', 'badge', 'pen', 'keychain'],
      'Plants': ['plant', 'pot', 'zen', 'flower'],
      'Electronics': ['electronics', 'smart', 'camera', 'device', 'charger', 'speaker'],
      'Speakers & Headphones': ['speakers', 'headphones', 'earbuds', 'audio', 'sound'],
      'Power Banks': ['power bank', 'charger', 'battery'],
      'Fitness Tracker Bands': ['band', 'watch', 'fitness', 'tracker'],
      'Diwali Idols': ['idol', 'ganesha', 'decor', 'statue', 'shrine'],
      'Premium Serveware': ['serveware', 'platter', 'tray', 'bowl', 'dish', 'cheese'],
      'Jute Totes': ['jute', 'tote', 'classic'],
      'Shopping Bags': ['jute', 'shopper', 'leather'],
      'Office Bags': ['jute', 'laptop', 'folder', 'sleeve'],
      'Designer Bags': ['jute', 'picnic', 'basket', 'embroidered'],
      'Gift Pouches': ['jute', 'wine', 'drawstring', 'pouch'],
      'Insulated Flasks': ['bottle', 'flask', 'insulated', 'vacuum', 'copper'],
      'Travel Tumblers': ['tumbler', 'mug', 'travel', 'coffee'],
      'Office Bottles': ['bottle', 'sports', 'glass', 'infuser'],
      'Gift Sets': ['set', 'hamper', 'combo', 'gift set'],
      'Customized Drinkware': ['custom', 'engraved', 'printed', 'magic'],
      'Acrylic Organizers': ['acrylic', 'organizer', 'tray', 'box'],
      'Acrylic Trophies': ['acrylic', 'trophy', 'award', 'plaque'],
      'Acrylic Display': ['display', 'frame', 'plate', 'holder', 'stand'],
      'Acrylic Gifts': ['coaster', 'calendar', 'led', 'paperweight'],
      'Customized Acrylic': ['custom', 'laser', 'tinted', 'welcome', 'sign'],
      'Wooden Organizers': ['wooden', 'organizer', 'pen holder', 'stand', 'tray', 'mahogany'],
      'Wooden Boxes': ['box', 'chest', 'slide-top', 'keepsake', 'pine'],
      'Wooden Kitchenware': ['board', 'platter', 'coaster', 'bowl', 'acacia'],
      'Wooden Diaries': ['notebook', 'diary', 'pen', 'rosewood', 'bamboo'],
      'Customized Wooden': ['carved', 'calendar', 'engraved', 'plaque', 'ganesha', 'tea box'],
      'Leather Keychains': ['leather', 'keychain', 'keyring', 'loop', 'strap'],
      'Metal Keychains': ['metal', 'chrome', 'carabiner', 'alloy', 'gold-plated', 'keyring'],
      'Acrylic Keychains': ['acrylic', 'charm', 'epoxy', 'glitter', 'keychain'],
      'Wooden Keychains': ['wooden', 'wood', 'bamboo', 'rosewood', 'maple', 'keychain'],
      'Utility Keychains': ['opener', 'led', 'torch', 'utility', 'keychain'],
      'Corporate Badges': ['name', 'badge', 'magnetic', 'brushed', 'gold', 'silver'],
      'Button Badges': ['button', 'pin', 'promotional', 'holographic', 'badge'],
      'Lapel Pins': ['lapel', 'pin', 'logo pin', 'enamel', 'brass', 'star'],
      'Event Badges': ['event', 'id', 'lanyard', 'holder', 'pass', 'vip', 'cardboard'],
      'Customized Badges': ['custom', 'shape', 'leather', 'acrylic button', 'die-cut'],
      'Acrylic Stands': ['acrylic', 'stand', 'holder', 'rack', 'signage'],
      'Wooden Stands': ['wooden', 'wood', 'easel', 'frame', 'block', 'docking'],
      'Metal Stands': ['metal', 'steel', 'holder', 'plate', 'iron', 'card stand'],
      'Tabletop Stands': ['tabletop', 'calendar', 'pen holder', 'display', 'rotating', 'charging'],
      'Customized Stands': ['custom', 'standee', 'logo', 'block', 'engraved'],
      'Wedding Boxes': ['shagun', 'potli', 'lacquer', 'box', 'gift box', 'dry fruit'],
      'Return Gifts': ['diya', 'platter', 'plaque', 'ganesh', 'silver-plated', 'return'],
      'Wedding Hampers': ['hamper', 'spa', 'bridesmaid', 'robe', 'groom', 'kit', 'rose quartz'],
      'Festive Gifts': ['toran', 'pooja', 'saffron', 'honey', 'incense', 'candle', 'diya'],
      'Bespoke Hampers': ['royal', 'chest', 'monogrammed', 'luxury', 'celebration', 'gilded'],
      'Rigid Boxes': ['rigid', 'box', 'gift box', 'drawer', 'collapsible', 'magnetic'],
      'Paper Bags': ['bag', 'paper bag', 'kraft bag', 'laminated', 'shopping carrier'],
      'Shipping Boxes': ['mailer', 'shipping', 'cargo', 'tube', 'self-sealing'],
      'Eco Packaging': ['biodegradable', 'sleeve', 'envelope', 'pouch', 'honeycomb', 'wrap', 'kraft'],
      'Custom Sleeves': ['bottle sleeve', 'hang tag', 'tissue', 'sticker', 'seal', 'logo']
    };

    const keywords = keywordMap[subcat] || [subcat.toLowerCase()];
    filtered = allProducts.filter(p => {
      const nameMatch = keywords.some(k => p.name.toLowerCase().includes(k));
      const descMatch = keywords.some(k => p.description.toLowerCase().includes(k));
      const catMatch = keywords.some(k => p.category.toLowerCase().includes(k));
      const contentMatch = p.contents ? p.contents.some(item => keywords.some(k => item.toLowerCase().includes(k))) : false;
      return nameMatch || descMatch || catMatch || contentMatch;
    });
  }

  if (filtered.length === 0) {
    filtered = allProducts.filter(p => p.category === "Gourmet" || p.category === "Celebrations");
  }

  grid.innerHTML = "";
  const titleEl = document.querySelector(".catalog-header h2");
  if (titleEl) {
    titleEl.innerHTML = `Bespoke Curation for: ${subcat}`;
  }

  filtered.forEach(hamper => {
    grid.appendChild(createProductCardElement(hamper));
  });

  lucide.createIcons();
}

// --- RAKHI EXCLUSIVE CATALOG RENDERING (raksha-bandhan.html) ---
function renderRakhiCatalogGrid(category = "All", sortBy = "default") {
  const grid = document.getElementById("rakhiProductsGrid");
  if (!grid) return;
  grid.innerHTML = "";

  let filtered = [...RAKHI_PRODUCTS];
  if (category !== "All") {
    filtered = filtered.filter(p => p.category === category);
  }

  if (sortBy === "low-high") {
    filtered.sort((a, b) => a.price - b.price);
  } else if (sortBy === "high-low") {
    filtered.sort((a, b) => b.price - a.price);
  }

  filtered.forEach(product => {
    const card = document.createElement("div");
    card.className = "product-card";

    card.innerHTML = `
      ${product.tag ? `<div class="product-badge">${product.tag}</div>` : ""}
      <div class="product-image-wrapper">
        <img src="${product.image}" alt="${product.name}">
      </div>
      <div class="product-info">
        <span class="product-category" style="color: var(--accent-gold-dark);">${product.category}</span>
        <h3 class="product-title">${product.name}</h3>
        <div class="product-rating">
          <i data-lucide="star" style="fill: var(--accent-gold); width: 14px; height: 14px; stroke: none;"></i>
          <strong>${product.rating}</strong>
          <span>(${product.reviewsCount} reviews)</span>
        </div>
        <div class="product-bottom">
          <div class="product-price">₹${product.price}</div>
          <button class="quick-add-link" onclick="event.stopPropagation(); addRakhiToCart('${product.id}')">
            Enquire +
          </button>
        </div>
      </div>
    `;
    grid.appendChild(card);
  });
  lucide.createIcons();
}

function addRakhiToCart(productId) {
  const product = RAKHI_PRODUCTS.find(p => p.id === productId);
  if (!product) return;

  const foundIndex = cart.findIndex(entry => entry.product.id === productId);
  if (foundIndex > -1) {
    cart[foundIndex].qty += 1;
  } else {
    cart.push({
      product: product,
      qty: 1
    });
  }

  saveCartAndSync();
  toggleCartDrawer();
}

function openRakhiDetail(productId) {
  const product = RAKHI_PRODUCTS.find(p => p.id === productId);
  if (!product) return;

  document.getElementById("detailModalImage").src = product.image;
  document.getElementById("detailModalCategory").innerHTML = product.category;
  document.getElementById("detailModalName").innerHTML = product.name;
  document.getElementById("detailModalRating").innerHTML = product.rating;
  document.getElementById("detailModalReviewsCount").innerHTML = `(${product.reviewsCount} reviews)`;
  document.getElementById("detailModalPrice").innerHTML = `₹${product.price}`;
  document.getElementById("detailModalDescription").innerHTML = product.description;

  const contentsList = document.getElementById("detailModalContentsList");
  contentsList.innerHTML = "<li>1x Designer Wrist Thread</li><li>Roli-Chawal Traditional Packs</li><li>Gift Protection Packing Envelope</li>";

  const addBtn = document.getElementById("detailModalAddBtn");
  if (addBtn) {
    addBtn.innerText = "Add to Enquiry List";
    addBtn.onclick = () => {
      addRakhiToCart(product.id);
      closeProductDetail();
    };
  }

  document.getElementById("productDetailModalOverlay").classList.add("open");
  lucide.createIcons();
}

// --- DYNAMIC SPECIFIC COLLECTION PAGES (birthdays.html, etc.) ---

function renderFilteredCollectionPage(category, pageTitle) {
  const grid = document.getElementById("catalogProductsGrid");
  if (!grid) return;

  const titleEl = document.querySelector(".section-title");
  if (titleEl) titleEl.innerHTML = pageTitle;

  grid.innerHTML = "";
  const filtered = PRE_CURATED_HAMPERS.filter(h => h.category === category);

  filtered.forEach(hamper => {
    grid.appendChild(createProductCardElement(hamper));
  });
  lucide.createIcons();
}

function createProductCardElement(hamper) {
  const card = document.createElement("div");
  card.className = "product-card";
  if (hamper.price > 4500) {
    card.classList.add("premium-glow");
  }

  const path = window.location.pathname;
  const pageName = path.substring(path.lastIndexOf('/') + 1);
  const isHomePage = pageName === "" || pageName === "index.html";
  const isCorporatePage = pageName !== "" && pageName !== "index.html" && pageName !== "about.html" && pageName !== "contact.html";

  if (isHomePage) {
    card.innerHTML = `
      <div class="product-image-wrapper">
        <img src="${hamper.image}" alt="${hamper.name}">
      </div>
      <div class="product-info" style="text-align: center; padding: 15px 10px;">
        <h3 class="product-title" style="font-size: 15px; margin-bottom: 0;">${hamper.name}</h3>
      </div>
    `;
  } else if (isCorporatePage) {
    card.innerHTML = `
      ${hamper.tag ? `<div class="product-badge">${hamper.tag}</div>` : ""}
      <div class="product-image-wrapper">
        <img src="${hamper.image}" alt="${hamper.name}">
      </div>
      <div class="product-info">
        <span class="product-category">${hamper.category}</span>
        <h3 class="product-title">${hamper.name}</h3>
        <div class="product-rating">
          <i data-lucide="star" style="fill: var(--accent-gold); width: 14px; height: 14px; stroke: none;"></i>
          <strong>${hamper.rating}</strong>
          <span>(${hamper.reviewsCount} reviews)</span>
        </div>
        <div class="product-bottom">
          <div class="product-price">
            ${hamper.oldPrice ? `<span>₹${hamper.oldPrice}</span>` : ""}
            ₹${hamper.price}
          </div>
          <button class="quick-add-link" onclick="event.stopPropagation(); openCorporateInquiry('${hamper.id}')">
            Enquire +
          </button>
        </div>
      </div>
    `;
  } else {
    card.innerHTML = `
      ${hamper.tag ? `<div class="product-badge">${hamper.tag}</div>` : ""}
      <div class="product-image-wrapper">
        <img src="${hamper.image}" alt="${hamper.name}">
      </div>
      <div class="product-info">
        <span class="product-category">${hamper.category}</span>
        <h3 class="product-title">${hamper.name}</h3>
        <div class="product-rating">
          <i data-lucide="star" style="fill: var(--accent-gold); width: 14px; height: 14px; stroke: none;"></i>
          <strong>${hamper.rating}</strong>
          <span>(${hamper.reviewsCount} reviews)</span>
        </div>
        <div class="product-bottom">
          <div class="product-price">
            ${hamper.oldPrice ? `<span>₹${hamper.oldPrice}</span>` : ""}
            ₹${hamper.price}
          </div>
          <button class="quick-add-link" onclick="event.stopPropagation(); addToCart('${hamper.id}')">
            Enquire +
          </button>
        </div>
      </div>
    `;
  }
  return card;
}

function openCorporateInquiry(hamperIdOrName, imageUrl, descriptionText) {
  const modal = document.getElementById("corporateInquiryModalOverlay");
  if (!modal) return;

  let categoryName = hamperIdOrName;
  let imgUrl = imageUrl;
  let descText = descriptionText;

  // Check if a hamper object matches the first parameter as ID
  const hamper = PRE_CURATED_HAMPERS.find(h => h.id === hamperIdOrName);
  if (hamper) {
    categoryName = hamper.name;
    imgUrl = hamper.image;
    descText = hamper.description;
  }

  // Set the product information inside the modal
  const nameEl = document.getElementById("corpModalName");
  if (nameEl) nameEl.innerText = categoryName;

  const prodInput = document.getElementById("corpProductInput");
  if (prodInput) prodInput.value = categoryName;

  const prodRef = document.getElementById("corpProductRef");
  if (prodRef) prodRef.value = categoryName;

  const catRef = document.getElementById("corpCategoryRef");
  if (catRef) catRef.value = (hamper && hamper.category) ? hamper.category : 'Corporate Gifting';

  const imgEl = document.getElementById("corpModalImage");
  if (imgEl) imgEl.src = imgUrl || 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=600&auto=format&fit=crop';

  const descEl = document.getElementById("corpModalDesc");
  if (descEl) descEl.innerText = descText || `Custom corporate packages containing premium ${categoryName.toLowerCase()} selections handpicked for gifting.`;

  // Pre-fill requirements textarea
  const messageField = document.getElementById("corpMessage");
  if (messageField) {
    messageField.value = `I am interested in raising a custom corporate proposal for: "${categoryName}". Please share details on bulk discounts, customization options, and expected shipping timelines.`;
  }

  // Display the modal using class
  modal.classList.add("open");
  lucide.createIcons();

  // Focus the first input field
  const nameField = document.getElementById("corpName");
  if (nameField) {
    nameField.focus();
  }
}

function closeCorporateModal() {
  const modal = document.getElementById("corporateInquiryModalOverlay");
  if (modal) {
    modal.classList.remove("open");
  }
}

// --- PERSONALIZER BUILDER (byo.html) ---

function renderBuilderBoxesGrid() {
  const grid = document.getElementById("boxesOptionsGrid");
  if (!grid) return;
  grid.innerHTML = "";

  PACKAGING_BOXES.forEach(box => {
    const card = document.createElement("div");
    card.className = `box-option ${byoSelectedBox?.id === box.id ? "selected" : ""}`;
    card.id = `box-opt-${box.id}`;
    card.onclick = () => selectBuilderBox(box);

    card.innerHTML = `
      <img src="${box.image}" alt="${box.name}" class="box-option-img">
      <h4 class="box-option-title">${box.name}</h4>
      <p style="font-size: 11px; color: var(--charcoal-muted); margin-bottom: 12px; height: 35px; overflow:hidden;">${box.description}</p>
      <div class="box-option-price">₹${box.price}</div>
    `;
    grid.appendChild(card);
  });
}

function renderBuilderFillersGrid(fcategory = "All") {
  const grid = document.getElementById("builderFillersGrid");
  if (!grid) return;
  grid.innerHTML = "";

  let filtered = [...FILLERS_ITEMS];
  if (fcategory !== "All") {
    filtered = filtered.filter(f => f.category === fcategory);
  }

  filtered.forEach(filler => {
    const qtyInBox = getBYOItemQty(filler.id);
    const card = document.createElement("div");
    card.className = `builder-item-card ${qtyInBox > 0 ? "added-in-box" : ""}`;

    card.innerHTML = `
      ${qtyInBox > 0 ? `<div class="builder-item-badge">${qtyInBox}</div>` : ""}
      <img src="${filler.image}" alt="${filler.name}" class="builder-item-img">
      <h4 class="builder-item-title">${filler.name}</h4>
      <div class="builder-item-price">₹${filler.price}</div>
      <button class="builder-item-add" onclick="addFillerToBox('${filler.id}')">Add To Box</button>
    `;
    grid.appendChild(card);
  });
}

function selectBuilderBox(box) {
  byoSelectedBox = box;
  document.querySelectorAll(".box-option").forEach(boxOpt => boxOpt.classList.remove("selected"));
  const activeOpt = document.getElementById(`box-opt-${box.id}`);
  if (activeOpt) activeOpt.classList.add("selected");
  updateBuilderSummary();
}

function getBYOItemQty(fillerId) {
  const found = byoSelectedItems.find(item => item.item.id === fillerId);
  return found ? found.qty : 0;
}

function addFillerToBox(fillerId) {
  if (!byoSelectedBox) {
    alert("Please complete Step 1 and select a Box Packaging style first!");
    switchBuilderStep(1);
    return;
  }

  const filler = FILLERS_ITEMS.find(f => f.id === fillerId);
  const found = byoSelectedItems.find(item => item.item.id === fillerId);

  if (found) {
    found.qty += 1;
  } else {
    byoSelectedItems.push({ item: filler, qty: 1 });
  }

  const activeChip = document.querySelector("#builderFillerCategoryChips .filter-chip.active");
  const fcat = activeChip ? activeChip.getAttribute("data-fcategory") : "All";
  renderBuilderFillersGrid(fcat);
  updateBuilderSummary();
}

function removeFillerFromBox(fillerId) {
  byoSelectedItems = byoSelectedItems.filter(item => item.item.id !== fillerId);
  const activeChip = document.querySelector("#builderFillerCategoryChips .filter-chip.active");
  const fcat = activeChip ? activeChip.getAttribute("data-fcategory") : "All";
  renderBuilderFillersGrid(fcat);
  updateBuilderSummary();
}

// --- SIDEBAR BYO SUMMARY ---
function updateBuilderSummary() {
  const boxNameText = document.getElementById("selectedBoxNameText");
  const itemsList = document.getElementById("sidebarAddedItemsList");
  const boxPriceText = document.getElementById("sidebarBoxPrice");
  const itemsPriceText = document.getElementById("sidebarItemsPrice");
  const totalPriceText = document.getElementById("sidebarTotalPrice");

  if (!boxNameText) return; // Guard for non-BYO pages

  if (!byoSelectedBox) {
    boxNameText.innerHTML = "Please select a packaging style...";
    boxPriceText.innerHTML = "₹0";
    itemsPriceText.innerHTML = "₹0";
    totalPriceText.innerHTML = "₹0";
    itemsList.innerHTML = `<div class="text-center" style="font-size: 12px; color: var(--charcoal-muted); padding-top: 30px;">No fillers added yet. Choose box first.</div>`;
    return;
  }

  boxNameText.innerHTML = byoSelectedBox.name;
  boxPriceText.innerHTML = `₹${byoSelectedBox.price}`;

  itemsList.innerHTML = "";
  if (byoSelectedItems.length === 0) {
    itemsList.innerHTML = `<div class="text-center" style="font-size: 12px; color: var(--charcoal-muted); padding-top: 30px;">Add gourmet fillers in Step 2.</div>`;
  } else {
    byoSelectedItems.forEach(entry => {
      const row = document.createElement("div");
      row.className = "sidebar-item-row";
      row.innerHTML = `
        <div style="flex-grow:1; padding-right:10px;">
          <strong>${entry.item.name}</strong> <span style="color:var(--charcoal-muted);">x${entry.qty}</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px;">
          <span style="font-weight:600;">₹${entry.item.price * entry.qty}</span>
          <button onclick="removeFillerFromBox('${entry.item.id}')" title="Remove">Remove</button>
        </div>
      `;
      itemsList.appendChild(row);
    });
  }

  const fillersCost = byoSelectedItems.reduce((acc, entry) => acc + (entry.item.price * entry.qty), 0);
  const totalCost = byoSelectedBox.price + fillersCost;

  itemsPriceText.innerHTML = `₹${fillersCost}`;
  totalPriceText.innerHTML = `₹${totalCost}`;
}

function switchBuilderStep(step) {
  if (step > 1 && !byoSelectedBox) {
    alert("Please select a packaging box style in Step 1 first!");
    return;
  }
  if (step > 2 && byoSelectedItems.length === 0) {
    alert("Please add at least 1 gourmet filler item in Step 2!");
    return;
  }

  byoBuilderStep = step;

  for (let i = 1; i <= 3; i++) {
    const nav = document.getElementById(`stepNav${i}`);
    const panel = document.getElementById(`builderStepPanel${i}`);
    if (i === step) {
      nav.classList.add("active");
      panel.classList.add("active");
    } else {
      nav.classList.remove("active");
      panel.classList.remove("active");
    }
    if (i < step) {
      nav.classList.add("completed");
    } else {
      nav.classList.remove("completed");
    }
  }

  const prevBtn = document.getElementById("builderPrevBtn");
  const nextBtn = document.getElementById("builderNextBtn");

  if (step === 1) {
    prevBtn.style.visibility = "hidden";
    nextBtn.innerHTML = "Next";
  } else if (step === 2) {
    prevBtn.style.visibility = "visible";
    nextBtn.innerHTML = "Next";
  } else if (step === 3) {
    prevBtn.style.visibility = "visible";
    nextBtn.innerHTML = "Add to Enquiry List";
  }
}

function navigateBuilderStep(direction) {
  if (direction === 1) {
    if (byoBuilderStep < 3) {
      switchBuilderStep(byoBuilderStep + 1);
    } else {
      addCustomBoxToCart();
    }
  } else {
    if (byoBuilderStep > 1) {
      switchBuilderStep(byoBuilderStep - 1);
    }
  }
}

function addCustomBoxToCart() {
  if (!byoSelectedBox || byoSelectedItems.length === 0) return;

  const fillersCost = byoSelectedItems.reduce((acc, entry) => acc + (entry.item.price * entry.qty), 0);
  const totalCost = byoSelectedBox.price + fillersCost;

  const description = byoSelectedItems.map(entry => `${entry.item.name} (x${entry.qty})`).join(", ");

  const customHamper = {
    id: `custom-${Date.now()}`,
    name: "Custom Personalized Hamper",
    image: byoSelectedBox.image,
    price: totalCost,
    isCustom: true,
    boxName: byoSelectedBox.name,
    contentsText: description,
    cardMessage: byoCard.message ? `Card: To ${byoCard.to || 'Someone'} - "${byoCard.message}" - From ${byoCard.from || 'Friend'}` : "No card attached"
  };

  cart.push({
    product: customHamper,
    qty: 1
  });

  saveCartAndSync();

  byoSelectedBox = null;
  byoSelectedItems = [];
  byoCard = { to: "", message: "", from: "", design: "red-gold" };
  document.getElementById("cardTo").value = "";
  document.getElementById("cardMessage").value = "";
  document.getElementById("cardFrom").value = "";

  renderBuilderBoxesGrid();
  renderBuilderFillersGrid("All");
  updateBuilderSummary();
  switchBuilderStep(1);

  window.location.href = "index.html";
}

// --- SHOPPING CART ---

function addToCart(productId) {
  const hamper = PRE_CURATED_HAMPERS.find(h => h.id === productId);
  if (!hamper) return;

  const foundIndex = cart.findIndex(entry => entry.product.id === productId);
  if (foundIndex > -1) {
    cart[foundIndex].qty += 1;
  } else {
    cart.push({
      product: hamper,
      qty: 1
    });
  }

  saveCartAndSync();
  toggleCartDrawer();
}

function updateCartQty(productId, delta) {
  const index = cart.findIndex(entry => entry.product.id === productId);
  if (index === -1) return;

  cart[index].qty += delta;
  if (cart[index].qty <= 0) {
    cart.splice(index, 1);
  }

  saveCartAndSync();
}

function removeCartItem(productId) {
  cart = cart.filter(entry => entry.product.id !== productId);
  saveCartAndSync();
}

function saveCartAndSync() {
  localStorage.setItem("taupha_cart", JSON.stringify(cart));
  updateCartBadge();
  renderCartDrawerContents();
}

function updateCartBadge() {
  const count = cart.reduce((acc, entry) => acc + entry.qty, 0);
  const badge = document.getElementById("cartBadgeCount");
  if (badge) badge.innerHTML = count;

  // Also update mobile drawer cart counts if they exist
  const mobCounts = document.querySelectorAll(".mobile-cart-count");
  mobCounts.forEach(el => {
    el.innerText = count;
  });
}

function toggleCartDrawer() {
  const drawer = document.getElementById("cartDrawerOverlay");
  drawer.classList.toggle("open");
  if (drawer.classList.contains("open")) {
    renderCartDrawerContents();
  }
}

function renderCartDrawerContents() {
  const container = document.getElementById("cartItemsContainer");
  const footerSection = document.getElementById("cartDrawerFooterSection");
  const subtotalText = document.getElementById("cartSubtotalText");

  if (cart.length === 0) {
    container.innerHTML = `
      <div class="cart-empty-state">
        <i data-lucide="clipboard-list" style="width:48px; height:48px; color:var(--accent-gold-dark); margin-bottom:15px; stroke-width:1.2;"></i>
        <h3>Your Enquiry List is empty</h3>
        <p>Explore our handcrafted premium collections to add items for enquiry.</p>
        <button class="btn-primary" onclick="toggleCartDrawer(); window.location.href='curated.html';">Browse Pre-curated</button>
      </div>
    `;
    footerSection.style.display = "none";
    lucide.createIcons();
    return;
  }

  footerSection.style.display = "block";
  container.innerHTML = "";

  const itemsList = document.createElement("div");
  itemsList.className = "cart-items-list";

  cart.forEach(entry => {
    const item = document.createElement("div");
    item.className = "cart-item";

    let customizationText = "";
    if (entry.product.isCustom) {
      customizationText = `
        <div class="cart-item-customization">
          <strong>Box:</strong> ${entry.product.boxName}<br>
          <strong>Includes:</strong> ${entry.product.contentsText}<br>
          <span style="font-style: italic; color: var(--primary-red);">${entry.product.cardMessage}</span>
        </div>
      `;
    }

    item.innerHTML = `
      <img src="${entry.product.image}" alt="${entry.product.name}" class="cart-item-img">
      <div class="cart-item-details">
        <h4 class="cart-item-title">${entry.product.name}</h4>
        ${customizationText}
        <div class="cart-item-price">₹${entry.product.price}</div>
        
        <div class="cart-item-qty-row">
          <div class="qty-selectors">
            <button class="qty-btn" onclick="updateCartQty('${entry.product.id}', -1)">-</button>
            <span class="qty-val">${entry.qty}</span>
            <button class="qty-btn" onclick="updateCartQty('${entry.product.id}', 1)">+</button>
          </div>
          <button class="cart-item-remove" onclick="removeCartItem('${entry.product.id}')">Remove</button>
        </div>
      </div>
    `;
    itemsList.appendChild(item);
  });

  container.appendChild(itemsList);
  const subtotal = cart.reduce((acc, entry) => acc + (entry.product.price * entry.qty), 0);
  subtotalText.innerHTML = `₹${subtotal}`;
}

// --- SECURE CHECKOUT WIZARD ---

function launchCheckoutWizard() {
  if (cart.length === 0) {
    alert("Please add items to your Enquiry List first!");
    return;
  }
  toggleCartDrawer();

  const overlay = document.getElementById("checkoutModalOverlay");
  overlay.innerHTML = `
<div class="checkout-modal" style="grid-template-columns: 1fr; max-width: 600px; max-height: 90vh; overflow-y: auto;">
  <div class="checkout-main" style="padding: 30px;">
    <div class="checkout-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ebdcb8; padding-bottom: 15px; margin-bottom: 20px;">
      <h3 class="checkout-title" style="font-family: var(--font-serif); font-size: 24px; color: var(--primary-red);">Submit Enquiry</h3>
      <button class="checkout-close-btn" onclick="closeCheckoutWizard()" style="background: none; border: none; cursor: pointer; display: flex; align-items: center;" title="Close">
        <i data-lucide="x" style="width: 24px; height: 24px; color: var(--charcoal-dark);"></i>
      </button>
    </div>
    
    <div id="enquiryFormContainer">
      <form class="corporate-form" id="enquiryForm" onsubmit="event.preventDefault(); submitEnquiry();">
        <div class="form-group" style="margin-bottom: 15px;">
          <label for="enquiryName" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 13px;">Your Name *</label>
          <input type="text" id="enquiryName" required placeholder="Enter your full name..." style="width: 100%; padding: 12px; border: 1px solid #ebdcb8; border-radius: 8px;">
        </div>
        <div class="form-group" style="margin-bottom: 15px;">
          <label for="enquiryPhone" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 13px;">Mobile / WhatsApp Number *</label>
          <input type="tel" id="enquiryPhone" required placeholder="10-digit mobile number..." style="width: 100%; padding: 12px; border: 1px solid #ebdcb8; border-radius: 8px;">
        </div>
        <div class="form-group" style="margin-bottom: 15px;">
          <label for="enquiryEmail" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 13px;">Email Address (Optional)</label>
          <input type="email" id="enquiryEmail" placeholder="Enter your email address..." style="width: 100%; padding: 12px; border: 1px solid #ebdcb8; border-radius: 8px;">
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
          <label for="enquiryMessage" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 13px;">Special Requirements / Custom Message</label>
          <textarea id="enquiryMessage" placeholder="Specify quantity, customization details, delivery dates or any other questions..." style="width: 100%; padding: 12px; border: 1px solid #ebdcb8; border-radius: 8px; height: 100px; resize: vertical; font-family: inherit;"></textarea>
        </div>
        
        <div class="enquiry-items-summary" style="background: var(--bg-cream); border: 1px solid #ebdcb8; border-radius: 8px; padding: 15px; margin-bottom: 25px;">
          <h4 style="font-family: var(--font-serif); font-size: 16px; margin-bottom: 10px; color: var(--accent-gold-dark);">Enquiry Items</h4>
          <div id="enquiryItemsList" style="max-height: 150px; overflow-y: auto;">
            <!-- Injected dynamically -->
          </div>
        </div>
        
        <button type="submit" class="btn-primary" style="width: 100%; padding: 14px; font-size: 16px; display: flex; align-items: center; justify-content: center; gap: 8px;">
          Send Enquiry <i data-lucide="send"></i>
        </button>
      </form>
    </div>
    
    <div id="enquirySuccessContainer" style="display: none; text-align: center; padding: 40px 20px;">
      <div style="width: 80px; height: 80px; background: rgba(184, 134, 11, 0.1); color: var(--accent-gold-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
        <i data-lucide="check-circle" style="width: 48px; height: 48px;"></i>
      </div>
      <h3 style="font-family: var(--font-serif); font-size: 24px; margin-bottom: 15px; color: var(--primary-red);">Enquiry Submitted!</h3>
      <p style="color: var(--charcoal-muted); line-height: 1.6; margin-bottom: 30px;">Thank you for reaching out to Taupha. We have received your query, and our concierge gifting team will contact you on your mobile / WhatsApp shortly to discuss your requirements.</p>
      <button class="btn-primary" onclick="closeCheckoutAndReset()" style="margin: 0 auto; min-width: 200px;">Back to Home</button>
    </div>
  </div>
</div>
  `;

  // Render items list
  const listContainer = document.getElementById("enquiryItemsList");
  listContainer.innerHTML = "";
  cart.forEach(entry => {
    let details = "";
    if (entry.product.isCustom) {
      details = `<div style="font-size:11px; color:var(--charcoal-muted); margin-top:2px;">Box: ${entry.product.boxName} | Contents: ${entry.product.contentsText}</div>`;
    }
    const itemEl = document.createElement("div");
    itemEl.style.display = "flex";
    itemEl.style.justifyContent = "space-between";
    itemEl.style.padding = "8px 0";
    itemEl.style.borderBottom = "1px solid rgba(235, 220, 184, 0.4)";
    itemEl.innerHTML = `
      <div>
        <strong style="font-size:13px; color:var(--charcoal-dark);">${entry.product.name}</strong>
        ${details}
      </div>
      <div style="font-size:13px; font-weight:600; color:var(--accent-gold-dark);">Qty: ${entry.qty}</div>
    `;
    listContainer.appendChild(itemEl);
  });

  overlay.classList.add("open");
  lucide.createIcons();
}

function submitEnquiry() {
  document.getElementById("enquiryFormContainer").style.display = "none";
  document.getElementById("enquirySuccessContainer").style.display = "block";
  cart = [];
  saveCartAndSync();
}

// --- CLOSE CHECKOUT ---
function closeCheckoutWizard() {
  document.getElementById("checkoutModalOverlay").classList.remove("open");
}

function renderCheckoutSummary() {
  const list = document.getElementById("checkoutSummaryItemsList");
  const subTotalText = document.getElementById("chkSubtotal");
  const grandTotalText = document.getElementById("chkGrandTotal");
  const payTotalText = document.getElementById("paymentSubmitBtnTotal");

  list.innerHTML = "";
  cart.forEach(entry => {
    const item = document.createElement("div");
    item.className = "chk-summary-item";
    item.innerHTML = `
      <img src="${entry.product.image}" alt="${entry.product.name}" class="chk-summary-img">
      <div class="chk-summary-info">
        <div class="chk-summary-name">${entry.product.name}</div>
        <div class="chk-summary-qty">Qty: ${entry.qty}</div>
      </div>
      <div class="chk-summary-price">₹${entry.product.price * entry.qty}</div>
    `;
    list.appendChild(item);
  });

  const total = cart.reduce((acc, entry) => acc + (entry.product.price * entry.qty), 0);
  subTotalText.innerHTML = `₹${total}`;
  grandTotalText.innerHTML = `₹${total}`;
  payTotalText.innerHTML = `₹${total}`;
}

function switchCheckoutStep(step) {
  checkoutStep = step;
  for (let i = 1; i <= 3; i++) {
    const nav = document.getElementById(`chkProgressStep${i}`);
    const panel = document.getElementById(`checkoutStepPanel${i}`);
    if (nav) {
      if (i === step) {
        nav.classList.add("active");
        nav.classList.remove("completed");
      } else if (i < step) {
        nav.classList.add("completed");
        nav.classList.remove("active");
      } else {
        nav.classList.remove("active", "completed");
      }
    }
    if (panel) {
      if (i === step) {
        panel.classList.add("active");
      } else {
        panel.classList.remove("active");
      }
    }
  }

  if (step === 4) {
    const panel4 = document.getElementById("checkoutStepPanel4");
    panel4.classList.add("active");
    document.querySelector(".checkout-progress-bar").style.visibility = "hidden";
  } else {
    document.querySelector(".checkout-progress-bar").style.visibility = "visible";
  }
}

function navigateCheckoutStep(direction) {
  const nextStep = checkoutStep + direction;
  if (checkoutStep === 2 && direction === 1 && !checkoutSelectedDate) {
    alert("Please select a delivery date tile before proceeding!");
    return;
  }
  if (nextStep >= 1 && nextStep <= 3) {
    switchCheckoutStep(nextStep);
  }
}

function generateCheckoutDates() {
  const grid = document.getElementById("checkoutDatesGrid");
  if (!grid) return;
  grid.innerHTML = "";

  const daysOfWeek = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
  const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

  const today = new Date();
  for (let i = 1; i <= 4; i++) {
    const dateObj = new Date();
    dateObj.setDate(today.getDate() + i);

    const dayName = daysOfWeek[dateObj.getDay()];
    const dateVal = dateObj.getDate();
    const monthName = months[dateObj.getMonth()];

    const dateStr = `${dayName}, ${dateVal} ${monthName}`;
    const tile = document.createElement("div");
    tile.className = "date-tile";
    if (checkoutSelectedDate === dateStr) {
      tile.classList.add("selected");
    }

    tile.onclick = () => {
      checkoutSelectedDate = dateStr;
      document.querySelectorAll(".date-tile").forEach(t => t.classList.remove("selected"));
      tile.classList.add("selected");
    };

    tile.innerHTML = `
      <div class="date-day">${dayName}</div>
      <div class="date-val">${dateVal}</div>
      <div class="date-month">${monthName}</div>
    `;
    grid.appendChild(tile);
  }
}

function completeOrder() {
  switchCheckoutStep(4);
  cart = [];
  saveCartAndSync();
}

function closeCheckoutAndReset() {
  closeCheckoutWizard();
  window.location.href = "/";
}

// --- PRODUCT DETAILS MODAL ---

function openProductDetail(productId) {
  const hamper = PRE_CURATED_HAMPERS.find(h => h.id === productId);
  if (!hamper) return;

  document.getElementById("detailModalImage").src = hamper.image;
  document.getElementById("detailModalCategory").innerHTML = hamper.category;
  document.getElementById("detailModalName").innerHTML = hamper.name;
  document.getElementById("detailModalRating").innerHTML = hamper.rating;
  document.getElementById("detailModalReviewsCount").innerHTML = `(${hamper.reviewsCount} reviews)`;
  document.getElementById("detailModalPrice").innerHTML = `₹${hamper.price}`;
  document.getElementById("detailModalDescription").innerHTML = hamper.description;

  const contentsList = document.getElementById("detailModalContentsList");
  contentsList.innerHTML = "";
  if (hamper.contents && hamper.contents.length > 0) {
    hamper.contents.forEach(item => {
      const li = document.createElement("li");
      li.innerHTML = item;
      contentsList.appendChild(li);
    });
  } else {
    contentsList.innerHTML = "<li>Premium curated selection of fine foods.</li>";
  }

  const addBtn = document.getElementById("detailModalAddBtn");
  if (addBtn) {
    addBtn.innerText = "Add to Enquiry List";
    addBtn.onclick = () => {
      addToCart(hamper.id);
      closeProductDetail();
    };
  }

  document.getElementById("productDetailModalOverlay").classList.add("open");
  lucide.createIcons();
}

function closeProductDetail() {
  document.getElementById("productDetailModalOverlay").classList.remove("open");
}

// --- DIARY FILTER TABS CONTROLLER ---
function filterDiaryGrid(category, btnElement) {
  if (btnElement) {
    document.querySelectorAll(".diary-filter-btn").forEach(b => b.classList.remove("active"));
    btnElement.classList.add("active");
  }
  const cards = document.querySelectorAll("#diaryGridContainer .diary-luxury-card");
  cards.forEach(card => {
    const cardCat = card.getAttribute("data-category");
    if (category === "all" || cardCat === category) {
      card.style.display = "flex";
      card.style.opacity = "0";
      card.style.transform = "translateY(10px)";
      setTimeout(() => {
        card.style.transition = "all 0.3s ease";
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
      }, 30);
    } else {
      card.style.display = "none";
    }
  });
}

// --- CARD HOLDER FILTER TABS CONTROLLER ---
function filterCardHolderGrid(category, btnElement) {
  if (btnElement) {
    document.querySelectorAll(".cardholder-filter-btn").forEach(b => b.classList.remove("active"));
    btnElement.classList.add("active");
  }
  const cards = document.querySelectorAll("#cardHolderGridContainer .diary-luxury-card");
  cards.forEach(card => {
    const cardCat = card.getAttribute("data-category");
    if (category === "all" || cardCat === category) {
      card.style.display = "flex";
      card.style.opacity = "0";
      card.style.transform = "translateY(10px)";
      setTimeout(() => {
        card.style.transition = "all 0.3s ease";
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
      }, 30);
    } else {
      card.style.display = "none";
    }
  });
}

// --- UNIVERSAL PROPOSAL & INQUIRY SUBMISSION CONTROLLER ---
function handleProposalSubmit(formElement) {
  if (!formElement) return;

  const formData = new FormData(formElement);
  const name = formData.get('name') || formElement.querySelector('[name="name"], [placeholder*="name"]')?.value || 'Client';
  const phone = formData.get('phone') || formElement.querySelector('[type="tel"]')?.value || '';
  const email = formData.get('email') || formElement.querySelector('[type="email"]')?.value || '';
  const location = formData.get('location') || formElement.querySelector('[name="location"]')?.value || '';
  const company = formData.get('company_name') || formData.get('company') || formElement.querySelector('[name="company_name"], [name="company"], [placeholder*="company"]')?.value || '';
  const product = formData.get('product_name') || formElement.querySelector('[name="product_name"]')?.value || '';
  const category = formData.get('category') || formElement.querySelector('select[name="category"]')?.value || 'Custom Gifting';
  const quantity = formData.get('quantity') || formElement.querySelector('[name="quantity"]')?.value || '';
  const budget = formData.get('budget') || formElement.querySelector('[name="budget"]')?.value || '';
  const message = formData.get('message') || formElement.querySelector('textarea')?.value || '';

  const productDetails = product || category;

  // Save directly to Laravel Backend Database
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  if (csrfToken && !formData.has('_token')) {
    formData.append('_token', csrfToken);
  }
  fetch('/inquiry', {
    method: 'POST',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': csrfToken || ''
    },
    body: formData
  }).catch(err => console.error('Error saving proposal to database:', err));

  // WhatsApp formatted message (Matching the reference screenshot 2 format exactly!)
  let waMsg = `❖ *NEW INQUIRY - TAUPHA BOUTIQUE*\n`;
  waMsg += `*Customer Name:* ${name}\n`;
  waMsg += `*Mobile No:* ${phone}\n`;
  if (email) waMsg += `*Email:* ${email}\n`;
  if (location) waMsg += `*Location:* ${location}\n`;
  if (company) waMsg += `*Company / Org:* ${company}\n`;
  waMsg += `*Product / Project Details:* ${productDetails}\n`;
  waMsg += `*Category:* ${category}\n`;
  if (quantity) waMsg += `*Estimated Quantity:* ${quantity}\n`;
  if (budget) waMsg += `*Budget per Unit:* ${budget}\n`;
  if (message) waMsg += `*Requirement Details:* ${message}\n`;

  const waText = encodeURIComponent(waMsg);
  const waUrl = `https://wa.me/919340873131?text=${waText}`;

  // Open WhatsApp directly in new window
  window.open(waUrl, '_blank');

  // Ensure modal container exists
  let modalOverlay = document.getElementById('proposalSuccessModalOverlay');
  if (!modalOverlay) {
    modalOverlay = document.createElement('div');
    modalOverlay.id = 'proposalSuccessModalOverlay';
    modalOverlay.className = 'proposal-success-overlay';
    document.body.appendChild(modalOverlay);
  }

  modalOverlay.innerHTML = `
    <div class="proposal-success-card">
      <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(39, 174, 96, 0.12); color: #27AE60; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 16px auto;">
        <i class="fa-solid fa-circle-check"></i>
      </div>
      <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent-gold-dark); font-weight: 700; display: block; margin-bottom: 4px;">Inquiry Sent</span>
      <h3 style="font-family: var(--font-serif); font-size: 24px; color: var(--charcoal-dark); margin: 0 0 10px 0;">Thank You, ${name}!</h3>
      <p style="font-size: 13.5px; color: #64748B; line-height: 1.5; margin-bottom: 22px;">
        Your inquiry for <strong>${product || category}</strong> has been submitted. We have opened WhatsApp with your exact product details. Our founder Jatin Modi &amp; team will assist you within <strong>2 hours</strong>.
      </p>

      <div style="display: flex; flex-direction: column; gap: 10px;">
        <a href="${waUrl}" target="_blank" style="background: #25D366; color: #fff; padding: 13px; font-size: 14px; font-weight: 700; text-decoration: none; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(37,211,102,0.35);">
          <i class="fa-brands fa-whatsapp" style="font-size: 18px;"></i> Open WhatsApp Chat
        </a>
        <button onclick="document.getElementById('proposalSuccessModalOverlay').classList.remove('open')" style="background: var(--bg-cream); color: var(--charcoal); border: 1px solid #ebdcb8; padding: 11px; font-size: 13.5px; font-weight: 600; border-radius: 10px; cursor: pointer;">
          Close Window
        </button>
      </div>
    </div>
  `;

  modalOverlay.classList.add('open');
  formElement.reset();
}

// --- TESTIMONIAL CAROUSEL CONTROLLER ---
let testimonialInterval = null;
let currentTestimonialIndex = 0;

function initTestimonialSlider() {
  const track = document.getElementById("testimonialTrack");
  if (!track) return;

  const slides = track.querySelectorAll(".testimonial-slide");
  const dotsContainer = document.getElementById("testimonialDots");
  const prevBtn = document.getElementById("testimonialPrevBtn");
  const nextBtn = document.getElementById("testimonialNextBtn");
  const carouselWrapper = document.getElementById("testimonialCarouselContainer");

  if (!slides || slides.length === 0) return;

  // Create indicator dots
  if (dotsContainer) {
    dotsContainer.innerHTML = "";
    slides.forEach((_, idx) => {
      const dot = document.createElement("button");
      dot.className = `testimonial-dot ${idx === 0 ? "active" : ""}`;
      dot.setAttribute("aria-label", `Go to slide ${idx + 1}`);
      dot.onclick = () => {
        goToTestimonialSlide(idx);
        restartTestimonialAutoPlay();
      };
      dotsContainer.appendChild(dot);
    });
  }

  function goToTestimonialSlide(index) {
    if (index < 0) {
      currentTestimonialIndex = slides.length - 1;
    } else if (index >= slides.length) {
      currentTestimonialIndex = 0;
    } else {
      currentTestimonialIndex = index;
    }

    track.style.transform = `translateX(-${currentTestimonialIndex * 100}%)`;

    // Update dots
    if (dotsContainer) {
      const dots = dotsContainer.querySelectorAll(".testimonial-dot");
      dots.forEach((d, i) => {
        if (i === currentTestimonialIndex) {
          d.classList.add("active");
        } else {
          d.classList.remove("active");
        }
      });
    }
  }

  window.goToTestimonialSlide = goToTestimonialSlide;
  window.nextTestimonialSlide = function() {
    goToTestimonialSlide(currentTestimonialIndex + 1);
  };
  window.prevTestimonialSlide = function() {
    goToTestimonialSlide(currentTestimonialIndex - 1);
  };

  if (nextBtn) {
    nextBtn.onclick = () => {
      window.nextTestimonialSlide();
      restartTestimonialAutoPlay();
    };
  }

  if (prevBtn) {
    prevBtn.onclick = () => {
      window.prevTestimonialSlide();
      restartTestimonialAutoPlay();
    };
  }

  function startTestimonialAutoPlay() {
    stopTestimonialAutoPlay();
    testimonialInterval = setInterval(() => {
      goToTestimonialSlide(currentTestimonialIndex + 1);
    }, 4500);
  }

  function stopTestimonialAutoPlay() {
    if (testimonialInterval) {
      clearInterval(testimonialInterval);
      testimonialInterval = null;
    }
  }

  function restartTestimonialAutoPlay() {
    stopTestimonialAutoPlay();
    startTestimonialAutoPlay();
  }

  if (carouselWrapper) {
    carouselWrapper.addEventListener("mouseenter", stopTestimonialAutoPlay);
    carouselWrapper.addEventListener("mouseleave", startTestimonialAutoPlay);
    carouselWrapper.addEventListener("touchstart", stopTestimonialAutoPlay, { passive: true });
    carouselWrapper.addEventListener("touchend", startTestimonialAutoPlay, { passive: true });
  }

  startTestimonialAutoPlay();
}

// Attach floating WhatsApp icon and initialize testimonial slider on load
document.addEventListener("DOMContentLoaded", function() {
  if (!document.querySelector(".floating-whatsapp-btn")) {
    const waFloat = document.createElement("a");
    waFloat.href = "https://wa.me/919340873131?text=" + encodeURIComponent("Hi Taupha, I am browsing your website and would like to inquire about customized Diaries, Keychains, and Card Holders.");
    waFloat.target = "_blank";
    waFloat.className = "floating-whatsapp-btn";
    waFloat.title = "Chat on WhatsApp with Taupha";
    waFloat.setAttribute("aria-label", "WhatsApp Chat");
    waFloat.innerHTML = '<i class="fa-brands fa-whatsapp"></i>';
    document.body.appendChild(waFloat);
  }

  if (window.lucide && typeof lucide.createIcons === 'function') {
    lucide.createIcons();
  }

  initTestimonialSlider();
});

