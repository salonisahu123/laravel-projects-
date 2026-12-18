

const RULES = {
  standardHotel:{id:"STD_HOTEL",clauseRef:"Clause 6.4",policyRoute:"capital",categoryName:"New Standard Hotel",minInvestment:200,subsidyPct:15,ceiling:50,roomReq:25,acRoomReq:25,disbursement:"lump_sum",
    docs:["Building sanction — must state Hotel","Final completion certificate","CA certificate excluding 2.01–2.12","Head-wise Tally ledger","Bank statements","Format 12 employee list with Aadhaar","APPCB CTO","Municipal Fire Dept NOC","FSSAI License","GST registration"]},
  miniResort:{id:"MINI_RESORT",clauseRef:"Clause 6.4",policyRoute:"capital",categoryName:"Mini Resort",minInvestment:200,subsidyPct:15,ceiling:50,roomReq:10,acRoomReq:0,disbursement:"lump_sum",
    docs:["Building sanction (Resort)","Final completion certificate","CA certificate","APPCB CTO","Fire NOC"]},
  deluxeHotel:{id:"DELUXE",clauseRef:"Clause 6.3",policyRoute:"capital",categoryName:"Deluxe / 3-Star+ Hotel & Resort",minInvestment:1000,subsidyPct:15,ceiling:500,roomReq:50,acRoomReq:50,disbursement:"lump_sum",
    docs:["Building sanction — Hotel/Resort wording","Final completion certificate","CA certificate ITCCS","Hotel classification certificate","APPCB CTO","Municipal Fire Dept NOC","Format 12 employee list","FSSAI License"]},
  heritageProprietorship:{id:"HERITAGE_PROP",clauseRef:"Clause 6.1",policyRoute:"capital",categoryName:"Heritage Hotel — Proprietorship",minInvestment:300,subsidyPct:15,ceiling:200,roomReq:null,acRoomReq:null,disbursement:"lump_sum",needsReview:true,
    docs:["Heritage certification from Tourism Dept","Title chain documents","ASI-approved conservation architect report","Before/after photographs","HRACC classification"]},
  heritageLeased:{id:"HERITAGE_LEASE",clauseRef:"Clause 6.2",policyRoute:"capital",categoryName:"Heritage Hotel — Tourism Dept Lease",minInvestment:1000,subsidyPct:15,ceiling:500,roomReq:null,acRoomReq:null,disbursement:"lump_sum",needsReview:true,
    docs:["Registered lease deed","Possession certificate","Heritage certification","Conservation architect report"]},
  wellness:{id:"WELLNESS",clauseRef:"Clause 6.5",policyRoute:"capital",categoryName:"Wellness / Ayurveda / Yoga Resort",minInvestment:500,subsidyPct:15,ceiling:200,roomReq:null,acRoomReq:null,disbursement:"lump_sum",
    docs:["Building sanction","AYUSH certification","CA certificate","APPCB CTO","Completion certificate"]},
  expansion:{id:"EXPANSION",clauseRef:"Clause 6.6",policyRoute:"capital",categoryName:"Expansion of Existing Hotel",minInvestment:100,subsidyPct:15,ceiling:500,roomReq:null,acRoomReq:null,disbursement:"lump_sum",
    docs:["Existing hotel classification","Current room count proof","Revised building sanction","Completion certificate","CA certificate for expansion only"]},
  wildlifeA:{id:"WILDLIFE_A",clauseRef:"Clause 6.15A",policyRoute:"capital",categoryName:"Wildlife Resort — Cat A (Kanha, Bandhavgarh, Pench, Ratapani)",minInvestment:500,subsidyPct:20,ceiling:100,roomReq:10,acRoomReq:0,disbursement:"lump_sum",needsReview:true,
    docs:["DFO written category certificate","Forest boundary proximity certificate","Forest Dept NOC","APPCB CTO (STP mandatory)"]},
  wildlifeB:{id:"WILDLIFE_B",clauseRef:"Clause 6.15B",policyRoute:"capital",categoryName:"Wildlife Resort — Cat B (Panna, Satpuda)",minInvestment:300,subsidyPct:20,ceiling:200,roomReq:7,acRoomReq:0,disbursement:"lump_sum",needsReview:true,
    docs:["DFO written category certificate","Forest proximity certificate","Forest Dept NOC","APPCB CTO"]},
  wildlifeC:{id:"WILDLIFE_C",clauseRef:"Clause 6.15C",policyRoute:"capital",categoryName:"Wildlife Resort — Cat C (All others + new safari gates of Cat A/B)",minInvestment:100,subsidyPct:20,ceiling:300,roomReq:5,acRoomReq:0,disbursement:"lump_sum",needsReview:true,
    docs:["DFO written category certificate","Forest Dept NOC","APPCB CTO"]},
  large:{id:"LARGE_IPA",clauseRef:"Clause 6.19",policyRoute:"ipa",categoryName:"Large Tourism Project (IPA)",minInvestment:1000,subsidyPct:30,ceiling:1500,roomReq:null,acRoomReq:null,empReq:50,disbursement:"phased_4yr",disbursementYears:[10,10,5,5],
    docs:["Investment proposal/DPR","Empowered Committee application","AP-resident employment roster with Aadhaar","Annual operation certificate","Board resolution"]},
  mega:{id:"MEGA_IPA",clauseRef:"Clause 6.19",policyRoute:"ipa",categoryName:"Mega Tourism Project (IPA)",minInvestment:5000,subsidyPct:30,ceiling:3000,roomReq:null,acRoomReq:null,empReq:100,disbursement:"phased_4yr",disbursementYears:[10,10,5,5],
    docs:["Investor-grade DPR","Empowered Committee application","AP-resident employment roster","Annual operation certificate","Financial closure proof"]},
  ultraMega:{id:"ULTRA_MEGA_IPA",clauseRef:"Clause 6.19",policyRoute:"ipa",categoryName:"Ultra-Mega Tourism Project (IPA)",minInvestment:10000,subsidyPct:30,ceiling:9000,roomReq:null,acRoomReq:null,empReq:200,disbursement:"phased_4yr",disbursementYears:[10,10,5,5],
    docs:["Investor-grade DPR","Empowered Committee application","AP-resident employment roster (200+)","Phase-wise implementation plan","Financial closure proof"]}
};

const TOOLTIPS = {
  eligInv:"Eligible investment means the project investment that qualifies under the policy after excluding non-eligible items. Land, certain soft costs, vehicles, working capital or other items may be excluded depending on the policy. Final eligible investment should be certified by CA and verified with the policy.",
  eligInvCr:"Enter project eligible investment in crore. Example: enter 10 for ₹10 crore. The calculator will internally convert it into lakh where required.",
  capital:"Capital subsidy is a direct subsidy calculated as a percentage of eligible investment, subject to category-specific maximum cap and policy conditions.",
  ipa:"IPA route generally applies to larger eligible investments. In this calculator, IPA route should be considered when eligible investment is ₹10 crore or above. Final IPA calculation requires policy verification.",
  compare:"This option compares Capital Subsidy and IPA route side-by-side. It does not guarantee which route will be approved. Expert review is recommended before filing.",
  category:"Project category decides subsidy percentage, maximum cap, minimum investment, room requirement and documents required. Wrong category selection can lead to rejection.",
  rooms:"AC lettable rooms are air-conditioned guest rooms that can be sold to guests. Only qualifying guest rooms should be counted.",
  employment:"Employment conditions may affect eligibility. AP resident employee requirement and total employment should be supported by records.",
  scst:"Special category ownership benefit, if any, depends on policy conditions and ownership proof.",
  durgam:"Remote or notified area benefit depends on official classification. Do not assume based only on distance or perception.",
  condNotMet:"These are issues that may reduce eligibility, block filing or require manual review.",
  manualReview:"Manual review is required where policy interpretation, category mapping, forest/wildlife location, document mismatch or route comparison cannot be safely automated.",
  estBenefit:"This is an indicative estimate based on selected inputs. It is not final approval.",
  maxCap:"Even if percentage calculation gives a higher amount, policy may limit the benefit to a maximum cap.",
  ca:"CA certification is required to validate eligible investment, disallowed items and supporting financial records.",
  tableAmts:"All amounts in policy tables are shown in ₹ lakh unless specifically mentioned otherwise. Example: ₹500 lakh = ₹5 crore."
};

const REJECTION_REASONS = [
  {r:"Land use not classified for tourism",w:"Master plan does not allow commercial/tourism use. Subsidy filing cannot proceed.",p:"Get master plan changed to Commercial/Tourism via T&CP before application",sev:"critical"},
  {r:"Entity name mismatch across documents",w:"Sale deed, GST, bank account and application must show identical legal name. Even minor variations cause hold-up.",p:"Identical name: Sale Deed, GST, Bank Account, Application form",sev:"critical"},
  {r:"Land diversion certificate missing",w:"Revenue dept clearance is mandatory before commercial construction. Missing = subsidy not processed.",p:"Apply to Revenue Dept before construction begins",sev:"critical"},
  {r:"Building sanction says Farm House or Marriage Garden — not Hotel/Resort",w:"Subsidy is for tourism units. Wrong use classification invalidates the project category.",p:"Amend T&CP sanction before construction — not after",sev:"critical"},
  {r:"Completion certificate is 'partial' — not final",w:"Most categories require final CC. Partial CC creates ambiguity on project closure.",p:"Obtain final completion certificate from competent authority",sev:"critical"},
  {r:"First commercial bill dated before final completion certificate",w:"Creates ambiguity on the 365-day window start. Department may treat application as time-barred.",p:"Start billing only after full operational readiness and final CC",sev:"critical"},
  {r:"CA certificate includes disallowed items (heads 2.01–2.12)",w:"External audit will reduce eligible cost. May reject specific heads entirely.",p:"CA must explicitly exclude all disallowed heads",sev:"critical"},
  {r:"APPCB Consent to Operate (CTO) missing — only CTE submitted",w:"CTE is consent to establish only. Commercial operation requires CTO.",p:"Apply for CTO before commercial operation — CTE alone is insufficient",sev:"critical"},
  {r:"Fire NOC from equipment installer — not Municipal Fire Dept",w:"Only municipal fire authority NOC is accepted. Vendor letter is not statutory clearance.",p:"NOC must come from Municipal Fire Department authority",sev:"high"},
  {r:"Asset photographs missing or taken during construction",w:"Site inspection cannot verify installation. Application gets returned.",p:"Fresh 3-angle photos of each facility after completion — dated",sev:"high"},
  {r:"Major expenses paid in cash — no bank trail",w:"Without bank trail, payments above ₹10,000 are not recognised in eligible capex.",p:"All payments above ₹10,000 via bank transfer",sev:"high"},
  {r:"Project cost below eligible threshold for category",w:"Falling below the minimum disqualifies the project from that category entirely.",p:"Verify minimum investment before finalising budget",sev:"high"},
  {r:"Lease deed not registered",w:"Unregistered lease has no statutory standing. Possession certificate also required.",p:"Register lease with stamp duty — obtain possession certificate",sev:"high"},
  {r:"Employee list not in Format 12 with Aadhaar copies",w:"AP residency cannot be verified without proper format and address proof.",p:"Format 12 with Aadhaar and AP address proof per employee",sev:"medium"},
  {r:"Application filed after 365-day window",w:"Clause 6.18(ii) is non-waivable. No exception provision exists in policy.",p:"File within 365 days of first commercial bill — no exceptions",sev:"critical"}
];

const FAQS = [
  {q:"Can I apply under both Capital Subsidy and IPA route for the same project?",a:"Generally no — each project is expected to be filed under one route based on its eligible investment size and category. The 'Compare Both Routes' option in the calculator is for evaluation only, to help you decide which route to pursue, not for simultaneous filing."},
  {q:"Is land cost included in eligible investment?",a:"No. Land cost is typically excluded from eligible investment across categories. Only construction, fixed plant & machinery, and specified capex heads (subject to CA certification) are considered."},
  {q:"What happens if I close the hotel within 3 years of receiving the subsidy?",a:"Clause 6.18(i) prescribes a refund schedule: 80% refund if closed in Year 1, 60% in Year 2, and 50% in Year 3 post-disbursement. Operating for the full 3-year period avoids this refund liability."},
  {q:"Does the 365-day filing window start from possession or from first commercial bill?",a:"It starts from the date of the first commercial bill (i.e., the date you begin billing guests), not from possession or completion certificate date. This is why aligning your completion certificate and first bill date matters."},
  {q:"Can a Chartered Accountant certify eligible investment themselves without site visit?",a:"CA certification should be backed by verifiable records — ledgers, bank statements and, where relevant, site verification. A certificate issued without supporting documentation increases scrutiny risk."},
  {q:"What is the difference between Consent to Establish (CTE) and Consent to Operate (CTO)?",a:"CTE from APPCB permits you to establish/construct the facility. CTO is required once you begin commercial operations. Filing with only a CTE, when CTO is required, is a common rejection reason."},
  {q:"Is the IPA route only for hotels above ₹50 crore?",a:"No. The IPA route generally becomes relevant from ₹10 crore of eligible investment upward, with Large (₹10 Cr+), Mega (₹50 Cr+) and Ultra-Mega (₹100 Cr+) tiers carrying different benefit ceilings and employment thresholds."},
  {q:"Do wildlife resort categories always require manual review?",a:"Yes. Wildlife resort categories (Cat A/B/C) require Forest Department coordination and DFO certification, which cannot be safely automated — manual expert review is strongly recommended for these categories."},
  {q:"What proof is accepted for AP-resident employees?",a:"Format 12 employee list along with Aadhaar copies and AP address proof for each employee is the standard requirement. Employees without valid AP address proof may not count toward the residency quota."},
  {q:"Can the Durgam (remote) area benefit be combined with the SC/ST ownership benefit?",a:"Both are separate add-ons under the Capital Subsidy route and are evaluated independently, but the combined effect on ceiling and rate should be verified against the latest policy text — this is a common area where expert review adds value."},
  {q:"What if my expansion increases rooms by less than 50%?",a:"Clause 6.6 requires a minimum 50% increase in room capacity for an expansion project to qualify. Increases below this threshold do not qualify under the expansion category."}
];

const APT_QA = [
  {q:"What is the core objective of APT Policy 2025?",a:"The policy is designed to incentivise new hotel, resort, heritage and wildlife-tourism capacity across Andhra Pradesh by offering capital subsidy or Investment Promotion Assistance (IPA), depending on project scale."},
  {q:"Who administers approvals under the policy?",a:"The AP Tourism Department, along with category-specific Empowered Committees for larger IPA-route projects, is responsible for scrutiny, approval and disbursement decisions."},
  {q:"What counts as 'eligible investment'?",a:"Eligible investment covers qualifying construction and fixed-asset capex certified by a Chartered Accountant, after excluding land cost, certain soft costs, and specific disallowed heads listed under the policy annexures."},
  {q:"How is Capital Subsidy calculated?",a:"Capital Subsidy is calculated as a fixed percentage of eligible investment (commonly 15% for standard categories, 20% for wildlife categories), subject to a category-specific maximum ceiling."},
  {q:"How does the IPA route differ from Capital Subsidy?",a:"IPA route applies to larger projects (generally ₹10 crore and above), with benefit disbursed over a phased 4-year schedule rather than as a lump sum, and carries its own employment thresholds."},
  {q:"What is the standard IPA disbursement schedule?",a:"For most large-scale IPA categories, disbursement follows a 10% / 10% / 5% / 5% split across Years 1 through 4 respectively, subject to annual operation certification."},
  {q:"Are heritage hotel categories treated differently?",a:"Yes. Heritage Hotel (Proprietorship) and Heritage Hotel (Tourism Dept Lease) both carry heritage-certification requirements from the Tourism Department and typically require manual policy review before filing."},
  {q:"What employment conditions apply?",a:"Larger IPA-route categories carry explicit minimum AP-resident employee thresholds (50 for Large, 100 for Mega, 200 for Ultra-Mega). Deluxe Hotel category separately requires at least 70% AP-resident employment under Clause 6.14."},
  {q:"What is the 365-day filing window?",a:"Clause 6.18(ii) requires the application to be filed within 365 days of the first commercial bill. This window is treated as non-waivable — there is no exception provision in the policy."},
  {q:"What happens if the property is sold or leased out during the lock-in?",a:"The policy expects the applicant to continue operating the project itself; transferring the property during the compliance period can affect subsidy eligibility and may trigger review or refund proceedings."},
  {q:"Can add-on benefits like SC/ST ownership or Durgam area apply to the IPA route?",a:"Generally, these Capital-Subsidy add-ons are not automatically extended to the IPA route unless the verified policy text specifically permits it — IPA benefit is calculated independently per the IPA table."},
  {q:"What if my category or clause mapping is unclear?",a:"Where category mapping, forest/wildlife proximity, heritage classification or route selection is ambiguous, the policy expects supporting departmental certificates (e.g., DFO certificate, heritage certification) and manual expert review before filing."}
];

const ELIG_CARDS = [
  {t:"Category Match",d:"The project must genuinely fit the selected category's definition — a mismatch between actual use and filed category is a leading rejection cause."},
  {t:"Eligible Capex Audit",d:"Only CA-certified, bank-trail-backed capex counts. Disallowed heads (2.01–2.12) must be explicitly excluded from the certificate."},
  {t:"Land Cost Exclusion",d:"Land acquisition cost is excluded from eligible investment across virtually all categories — do not include it in your capex figure."},
  {t:"Entity Name Consistency",d:"Sale deed, GST registration, bank account and the application form must all reflect an identical legal entity name."},
  {t:"Minimum Investment Threshold",d:"Each category carries its own minimum eligible investment. Falling below it disqualifies the project from that category entirely."},
  {t:"Room / AC Room Requirement",d:"Standard and Deluxe categories carry minimum lettable and AC-room counts that must be met and demonstrable via floor plans."},
  {t:"Employment & Residency Proof",d:"AP-resident employment thresholds must be backed by Format 12 lists, Aadhaar copies and valid AP address proof."},
  {t:"Timeline Compliance",d:"Application must be filed within 365 days of the first commercial bill — this condition is strictly non-waivable."},
  {t:"Operational Continuity",d:"Projects must remain operational for a minimum of 3 years post-disbursement, or face a sliding-scale refund obligation."},
  {t:"Statutory Clearances",d:"APPCB consent, municipal fire NOC, FSSAI licensing and building-use sanction must all be current and correctly worded."}
];

const ELIG_WARNINGS = [
  "Filing under the wrong category cannot always be corrected after submission — verify category mapping before you file.",
  "A single mismatched name across sale deed, GST and bank account can hold up an otherwise eligible application.",
  "Partial completion certificates are routinely treated as incomplete filings and returned for resubmission.",
  "Cash payments above ₹10,000 are excluded from eligible capex — always maintain a clean bank trail.",
  "CTE (Consent to Establish) alone does not satisfy the APPCB clearance requirement — CTO is mandatory for operational projects.",
  "Wildlife resort categories without DFO written certification are highly likely to require additional manual review cycles.",
  "Missing or undated post-completion asset photographs can stall site verification indefinitely.",
  "Filing after the 365-day window has no exception provision under the current policy text."
];

const DOC_BLOCKS = [
  {t:"Land & Title",items:["Registered sale deed / lease deed","Land diversion certificate (if applicable)","Title chain documents","Possession certificate (for leased sites)"]},
  {t:"Building Approvals",items:["Building sanction plan — correct use classification","Revised sanction (for expansions)","Completion certificate — final, not partial","Hotel/Resort classification certificate"]},
  {t:"Statutory Compliance",items:["APPCB Consent to Establish (CTE)","APPCB Consent to Operate (CTO)","Municipal Fire Department NOC","FSSAI license","GST registration certificate"]},
  {t:"Financials & CA Certification",items:["CA certificate excluding disallowed heads 2.01–2.12","Head-wise Tally / accounting ledger","Bank statements with payment trail","Board resolution (for corporate applicants)"]},
  {t:"Employment Records",items:["Format 12 employee list","Aadhaar copies for each employee","AP address proof per employee","Salary register / payroll records"]},
  {t:"Operational Evidence",items:["First commercial bill copy","Dated 3-angle asset photographs","Annual operation certificate","Guest occupancy records"]},
  {t:"Heritage-Specific",items:["Heritage certification from Tourism Department","ASI-approved conservation architect report","Before/after restoration photographs","HRACC classification certificate"]},
  {t:"Wildlife-Specific",items:["DFO written category certificate","Forest boundary proximity certificate","Forest Department NOC","STP clearance (Cat A zones)"]},
  {t:"IPA / Large-Scale Projects",items:["Investment proposal / DPR","Empowered Committee application","Phase-wise implementation plan","Financial closure proof"]}
];

const IPA_MIN_CR = 10;

/* ============================================================
   FORMATTERS
   ============================================================ */
const inr = n => Math.round(n).toLocaleString("en-IN");
const fmtL = n => {
  if(!n || n < 0) return "₹0";
  if(n >= 10000000) return `₹${(n/10000000).toFixed(2)} Cr`;
  if(n >= 100000) return `₹${(n/100000).toFixed(1)} L`;
  return `₹${Math.round(n).toLocaleString()}`;
};
const crLakh = lakh => {
  if(!lakh || lakh < 0) return "₹0.00 Cr (₹0 Lakh)";
  const cr = lakh/100;
  return `₹${cr.toFixed(2)} Cr (₹${inr(lakh)} Lakh)`;
};
const crOnly = lakh => `₹${((lakh||0)/100).toFixed(2)} Cr`;
const tblAmt = lakh => {
  if(!lakh) return "—";
  return `₹${inr(lakh)} L = ₹${(lakh/100).toFixed(lakh % 100 === 0 ? 0 : 2)} Cr`;
};

/* ============================================================
   CALCULATION ENGINE
   ============================================================ */
function calcCapitalBenefit(rule, invL){
  const gross = invL * rule.subsidyPct / 100;
  const capped = rule.ceiling ? Math.min(gross, rule.ceiling) : gross;
  return {pct:rule.subsidyPct, gross, ceiling:rule.ceiling, benefit:capped};
}

function calcIpaBenefit(inp, invL){
  const invCr = invL / 100;
  if(invCr < IPA_MIN_CR){
    return {relevant:false, verified:false, benefit:0,
      note:"IPA route is generally relevant only for eligible investment of ₹10 crore or above. Based on the current input, Capital Subsidy route appears more relevant. Please verify with the latest policy and expert review."};
  }
  const ipaRule = RULES[inp.projectKey];
  if(ipaRule && ipaRule.policyRoute === "ipa"){
    const calculated = invL * ipaRule.subsidyPct / 100;
    const gross = Math.min(calculated, ipaRule.ceiling);
    const capped = calculated > ipaRule.ceiling;
    const schedule = ipaRule.disbursementYears.map((p,i) => ({yr:i+1, pct:p, amt: gross * p / ipaRule.subsidyPct}));
    return {relevant:true, verified:true, calculated, benefit:gross, capped, pct:ipaRule.subsidyPct, ceiling:ipaRule.ceiling,
      schedule, empReq:ipaRule.empReq, minInv:ipaRule.minInvestment, rule:ipaRule,
      addonNote:"Under the IPA route, additional add-on benefits such as SC/ST ownership benefit, backward/remote area benefit or other extra subsidy components are not added unless specifically permitted by the verified policy. IPA route is calculated separately as per the IPA table."};
  }
  return {relevant:true, verified:false, benefit:0,
    note:"IPA route calculation requires verified policy formula and project-specific review. This calculator can flag IPA consideration for ₹10 Cr+ eligible investment, but final IPA benefit should be confirmed manually. Manual review recommended for final IPA route confirmation."};
}

function calcPolicy(inp){
  const rule = RULES[inp.projectKey];
  if(!rule) return null;

  const invCr = parseFloat(inp.eligibleCapex) || 0;
  const inv = invCr * 100;
  const acRooms = parseInt(inp.acRooms) || 0;
  const totalRooms = parseInt(inp.proposedRooms) || acRooms;
  const existRooms = parseInt(inp.existingRooms) || 0;
  const totalEmp = parseInt(inp.totalEmployees) || 0;
  const apEmp = parseInt(inp.apEmployees) || 0;
  const apPct = totalEmp > 0 ? Math.round((apEmp/totalEmp)*100) : 0;

  const missing = [], warnings = [], satisfied = [];
  let status = "eligible";
  let subsidyL = 0;
  let disbursement = null;

  if(inp.projectKey === "expansion"){
    const newT = parseInt(inp.proposedRooms) || 0;
    if(existRooms > 0 && newT > 0){
      const pct = Math.round(((newT - existRooms)/existRooms)*100);
      if(newT < existRooms * 1.5){
        status = "ineligible";
        missing.push(`Capacity increase is ${pct}% — need minimum 50%. Require at least ${Math.ceil(existRooms*1.5)} total rooms.`);
      } else {
        satisfied.push(`Capacity increase: ${pct}% ✓`);
      }
    }
  }

  if(inv > 0 && inv < rule.minInvestment){
    status = "ineligible";
    missing.push(`Eligible investment ${fmtL(inv*100000)} is below minimum ${fmtL(rule.minInvestment*100000)} for this category.`);
  } else if(inv >= rule.minInvestment && inv > 0){
    satisfied.push(`Eligible investment ${fmtL(inv*100000)} meets minimum ${fmtL(rule.minInvestment*100000)} ✓`);
  }

  const roomsCheck = acRooms || totalRooms;
  if(rule.acRoomReq > 0 && roomsCheck < rule.acRoomReq){
    if(status === "eligible") status = "partial";
    missing.push(`Minimum ${rule.acRoomReq} AC lettable rooms required — entered ${roomsCheck}.`);
  } else if(rule.acRoomReq > 0 && roomsCheck > 0){
    satisfied.push(`AC rooms: ${roomsCheck} (min ${rule.acRoomReq}) ✓`);
  }

  if(!rule.acRoomReq && rule.roomReq > 0 && inp.projectKey !== "expansion"){
    if(roomsCheck < rule.roomReq){
      if(status === "eligible") status = "partial";
      missing.push(`Minimum ${rule.roomReq} lettable rooms required — entered ${roomsCheck}.`);
    } else if(roomsCheck > 0){
      satisfied.push(`Rooms: ${roomsCheck} (min ${rule.roomReq}) ✓`);
    }
  }

  if(rule.empReq > 0){
    if(apEmp < rule.empReq){
      if(status === "eligible") status = "partial";
      missing.push(`Minimum ${rule.empReq} AP-resident employees required — entered ${apEmp}.`);
    } else {
      satisfied.push(`AP employment: ${apEmp} (min ${rule.empReq}) ✓`);
    }
  }

  if(inp.projectKey === "deluxeHotel" && totalEmp > 0){
    const needed = Math.ceil(totalEmp * 0.7);
    if(apPct < 70){
      if(status === "eligible") status = "partial";
      missing.push(`Clause 6.14: 70% AP employment required. Current: ${apPct}% — need ${needed - apEmp} more AP employees.`);
    } else if(apEmp > 0){
      satisfied.push(`70% AP employment: ${apPct}% ✓`);
    }
  }

  if(!inp.withinTimeline){
    status = "ineligible";
    missing.push("Application must be within 365 days of first commercial bill — non-waivable (Clause 6.18ii).");
  }
  if(!inp.operate3Yr){
    warnings.push("3 years operation is mandatory. Closure triggers refund: Year 1 = 80%, Year 2 = 60%, Year 3 = 50% (Clause 6.18i).");
  }

  if(status !== "ineligible"){
    if(rule.disbursement === "lump_sum"){
      const g = inv * rule.subsidyPct / 100;
      subsidyL = rule.ceiling ? Math.min(g, rule.ceiling) : g;
    } else if(rule.disbursement === "phased_4yr"){
      const g = Math.min(inv * rule.subsidyPct / 100, rule.ceiling);
      subsidyL = g;
      disbursement = rule.disbursementYears.map((p,i) => ({yr:i+1, pct:p, amt: g * p / rule.subsidyPct}));
    }
  }

  let scstBonus = 0, remoteBonus = 0;
  const isIpaRoute = inp.projectRoute === "ipa";
  if(isIpaRoute){
    if(inp.scstOwner === "yes" || inp.remoteArea === "yes"){
      warnings.push("Add-on benefits (SC/ST ownership, backward/remote area) are not added under IPA route unless specifically permitted by the verified policy. IPA is calculated separately as per the IPA table.");
    }
  } else {
    if(inp.scstOwner === "yes" && status !== "ineligible"){
      scstBonus = inv * 0.05;
      warnings.push("SC/ST 100% ownership (Clause 6.21): +5% additional — verify documentation. Applies to Capital Subsidy route only.");
    }
    if(inp.remoteArea === "yes" && status !== "ineligible"){
      if(inp.projectKey === "wildlifeC"){
        subsidyL = inv * 0.25;
        warnings.push("Durgam area + Wildlife Cat C: no ceiling, 25% rate applied. Tourism Dept written classification required.");
      } else {
        remoteBonus = inv * 0.05;
        warnings.push("Durgam area (Clause 6.16): +5%, no upper ceiling, reduced thresholds. Tourism Dept written classification required. Applies to Capital Subsidy route only.");
      }
    }
  }

  const capital = calcCapitalBenefit(rule, inv);
  const ipa = calcIpaBenefit(inp, inv);

  if(inp.projectRoute === "ipa" && invCr > 0 && invCr < IPA_MIN_CR){
    missing.push("IPA route selected but eligible investment is below ₹10 crore (₹1,000 lakh). IPA route is generally relevant only at ₹10 crore or above.");
    if(status === "eligible") status = "partial";
  }

  return {status, subsidyL, missing, warnings, satisfied, docs:rule.docs, disbursement, rule,
    needsReview: !!rule.needsReview, scstBonus, remoteBonus, inv, invCr, apPct, totalEmp, apEmp,
    route: inp.projectRoute, capital, ipa};
}

/* ============================================================
   NAVIGATION
   ============================================================ */
const SECTIONS = ["overview","calculator","apt","tables","eligibility","documents","mistakes","expert"];

function goSection(name){
  SECTIONS.forEach(s => {
    document.getElementById("sec-"+s).style.display = (s === name) ? "block" : "none";
  });
  document.querySelectorAll(".sec-nav-item").forEach(el => {
    el.classList.toggle("active", el.dataset.section === name);
  });
  window.scrollTo({top:0, behavior:"smooth"});
}

document.querySelectorAll(".sec-nav-item").forEach(el => {
  el.addEventListener("click", () => goSection(el.dataset.section));
});

/* ============================================================
   TOOLTIPS
   ============================================================ */
const tooltipBox = document.getElementById("tooltipBox");
document.querySelectorAll(".info-btn").forEach(btn => {
  btn.addEventListener("mouseenter", e => showTooltip(e, btn.dataset.tip));
  btn.addEventListener("mouseleave", hideTooltip);
  btn.addEventListener("click", e => {
    e.stopPropagation();
    if(tooltipBox.style.display === "block"){ hideTooltip(); }
    else { showTooltip(e, btn.dataset.tip); }
  });
});
document.addEventListener("click", hideTooltip);

function showTooltip(e, key){
  const text = TOOLTIPS[key];
  if(!text) return;
  tooltipBox.textContent = text;
  tooltipBox.style.display = "block";
  const rect = e.target.getBoundingClientRect();
  let left = rect.left;
  let top = rect.bottom + 10;
  const boxWidth = 280;
  if(left + boxWidth > window.innerWidth - 20) left = window.innerWidth - boxWidth - 20;
  if(top + 120 > window.innerHeight) top = rect.top - 120;
  tooltipBox.style.left = left + "px";
  tooltipBox.style.top = top + "px";
}
function hideTooltip(){ tooltipBox.style.display = "none"; }

/* ============================================================
   CALCULATOR FORM BEHAVIOUR
   ============================================================ */
let currentRoute = "capital";
const routeNotes = {
  capital: "Capital Subsidy applies as a direct percentage of eligible investment, capped by category ceiling.",
  ipa: "IPA route generally applies to eligible investment of ₹10 crore or above, disbursed over a phased 4-year schedule.",
  compare: "Compares Capital Subsidy and IPA route side-by-side to help you evaluate which is more relevant. Expert review recommended before filing."
};

document.querySelectorAll(".route-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".route-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    currentRoute = btn.dataset.route;
    document.getElementById("routeNote").textContent = routeNotes[currentRoute];
  });
});

const projectKeySelect = document.getElementById("projectKey");
const expansionFields = document.getElementById("expansionFields");

function updateCategoryPreview(){
  const rule = RULES[projectKeySelect.value];
  const preview = document.getElementById("catPreview");
  if(!rule){ preview.innerHTML = ""; return; }
  preview.innerHTML = `
    <div class="cp-name">${rule.categoryName}</div>
    <div class="cp-row"><span>Clause Reference</span><b>${rule.clauseRef}</b></div>
    <div class="cp-row"><span>Subsidy %</span><b>${rule.subsidyPct}%</b></div>
    <div class="cp-row"><span>Maximum Cap</span><b>${tblAmt(rule.ceiling)}</b></div>
    <div class="cp-row"><span>Minimum Investment</span><b>${tblAmt(rule.minInvestment)}</b></div>
  `;
  expansionFields.style.display = (projectKeySelect.value === "expansion") ? "block" : "none";
}
projectKeySelect.addEventListener("change", updateCategoryPreview);
updateCategoryPreview();

const existingRoomsEl = document.getElementById("existingRooms");
const proposedRoomsEl = document.getElementById("proposedRooms");
function updateExpansionHint(){
  const ex = parseInt(existingRoomsEl.value) || 0;
  const pr = parseInt(proposedRoomsEl.value) || 0;
  const hint = document.getElementById("expansionHint");
  if(ex > 0 && pr > 0){
    const pct = Math.round(((pr-ex)/ex)*100);
    hint.textContent = `Capacity increase: ${pct}% (needs ≥ 50%)`;
    hint.style.color = pct >= 50 ? "var(--alert-green)" : "var(--alert-red)";
  } else {
    hint.textContent = "";
  }
}
existingRoomsEl.addEventListener("input", updateExpansionHint);
proposedRoomsEl.addEventListener("input", updateExpansionHint);

const totalEmpEl = document.getElementById("totalEmployees");
const apEmpEl = document.getElementById("apEmployees");
function updateEmpHint(){
  const t = parseInt(totalEmpEl.value) || 0;
  const m = parseInt(apEmpEl.value) || 0;
  const hint = document.getElementById("empHint");
  if(t > 0){
    const pct = Math.round((m/t)*100);
    hint.textContent = `AP-resident share: ${pct}% (Deluxe Hotel needs ≥ 70%)`;
    hint.style.color = pct >= 70 ? "var(--alert-green)" : "var(--alert-amber)";
  } else {
    hint.textContent = "";
  }
}
totalEmpEl.addEventListener("input", updateEmpHint);
apEmpEl.addEventListener("input", updateEmpHint);

function validateForm(inp){
  const errs = [];
  if(!inp.eligibleCapex || parseFloat(inp.eligibleCapex) <= 0){
    errs.push("Please enter a valid eligible investment amount greater than zero.");
  }
  if(parseFloat(inp.eligibleCapex) < 0){
    errs.push("Eligible investment cannot be negative.");
  }
  if(parseInt(inp.apEmployees) > parseInt(inp.totalEmployees) && parseInt(inp.totalEmployees) > 0){
    errs.push("AP-resident employees cannot exceed total employees.");
  }
  return errs;
}

function generateReport(){
  const inp = {
    projectKey: projectKeySelect.value,
    projectRoute: currentRoute,
    eligibleCapex: document.getElementById("eligibleCapex").value,
    acRooms: document.getElementById("acRooms").value,
    existingRooms: existingRoomsEl.value,
    proposedRooms: proposedRoomsEl.value,
    totalEmployees: totalEmpEl.value,
    apEmployees: apEmpEl.value,
    scstOwner: document.getElementById("scstOwner").value,
    remoteArea: document.getElementById("remoteArea").value,
    withinTimeline: document.getElementById("withinTimeline").checked,
    operate3Yr: document.getElementById("operate3Yr").checked
  };

  const errs = validateForm(inp);
  const warnBox = document.getElementById("formWarnings");
  if(errs.length){
    warnBox.innerHTML = `<div class="warn-box">${errs.join("<br>")}</div>`;
    return;
  }
  warnBox.innerHTML = "";

  const result = calcPolicy(inp);
  renderReport(result);

  document.getElementById("reportPlaceholder").style.display = "none";
  const out = document.getElementById("reportOutput");
  out.style.display = "block";
  out.scrollIntoView({behavior:"smooth", block:"start"});
}

function statusLabel(s){
  return {eligible:"Eligible", partial:"Partially Eligible", ineligible:"Not Eligible", review:"Manual Review Required"}[s] || s;
}

function renderReport(res){
  const out = document.getElementById("reportOutput");
  let html = "";

  const bannerStatus = res.needsReview ? "review" : res.status;
  html += `<div class="status-banner ${bannerStatus}">
    <span>${statusLabel(bannerStatus)}</span>
    <span style="font-size:12.5px;font-weight:600;text-transform:uppercase;">${res.route} route</span>
  </div>`;

  html += `<div class="inv-summary"><span>Eligible Investment</span>${crLakh(res.inv)}</div>`;

  if(res.route === "capital"){
    html += `<div class="premium-card result-card">
      <h4>Capital Subsidy Result</h4>
      <div class="result-line"><span>Estimated Benefit</span><b>${tblAmt(res.subsidyL)}</b></div>
      <div class="result-line"><span>Applicable %</span><b>${res.capital.pct}%</b></div>
      <div class="result-line"><span>Maximum Cap</span><b>${tblAmt(res.capital.ceiling)}</b></div>
      ${res.scstBonus ? `<div class="result-line"><span>SC/ST Ownership Add-on (+5%)</span><b>${tblAmt(res.scstBonus)}</b></div>` : ""}
      ${res.remoteBonus ? `<div class="result-line"><span>Durgam Area Add-on (+5%)</span><b>${tblAmt(res.remoteBonus)}</b></div>` : ""}
      ${res.capital.gross > res.capital.ceiling ? `<div class="footnote">Calculated amount (${tblAmt(res.capital.gross)}) exceeds the category ceiling — benefit has been capped.</div>` : ""}
    </div>`;
  } else if(res.route === "ipa"){
    html += `<div class="premium-card result-card">
      <h4>IPA Route Assessment</h4>`;
    if(res.ipa.relevant && res.ipa.verified){
      html += `
      <div class="result-line"><span>Estimated Phased Benefit</span><b>${tblAmt(res.ipa.benefit)}</b></div>
      <div class="result-line"><span>Applicable %</span><b>${res.ipa.pct}%</b></div>
      <div class="result-line"><span>Maximum Cap</span><b>${tblAmt(res.ipa.ceiling)}</b></div>
      <div class="phase-grid">
        ${res.ipa.schedule.map(s => `<div class="phase-cell"><div class="yr">Year ${s.yr}</div><div class="pct">${s.pct}%</div><div class="amt">${tblAmt(s.amt)}</div></div>`).join("")}
      </div>
      <div class="footnote">${res.ipa.addonNote}</div>`;
    } else {
      html += `<div class="alert-card gold">${res.ipa.note}</div>`;
    }
    html += `</div>`;
  } else if(res.route === "compare"){
    const invCr = res.invCr;
    if(invCr < IPA_MIN_CR){
      html += `<div class="alert-card gold">
        IPA route is not relevant below ₹10 crore eligible investment. Capital Subsidy is the applicable route for this project size.
      </div>
      <div class="premium-card result-card">
        <h4>Capital Subsidy Estimate</h4>
        <div class="result-line"><span>Estimated Benefit</span><b>${tblAmt(res.subsidyL)}</b></div>
        <div class="result-line"><span>Applicable %</span><b>${res.capital.pct}%</b></div>
        <div class="result-line"><span>Maximum Cap</span><b>${tblAmt(res.capital.ceiling)}</b></div>
      </div>`;
    } else {
      const ipaRows = res.ipa.verified ? res.ipa : null;
      html += `<div class="table-wrap"><table>
        <tbody>
          <tr><td>Eligibility Status</td><td>${statusLabel(res.status)}</td><td>${ipaRows ? "Requires Empowered Committee approval" : "Not auto-verified"}</td></tr>
          <tr><td>Eligible Investment</td><td colspan="2">${crLakh(res.inv)}</td></tr>
          <tr><td>% Basis</td><td>${res.capital.pct}%</td><td>${ipaRows ? ipaRows.pct+"%" : "—"}</td></tr>
          <tr><td>Calculated Benefit</td><td>${tblAmt(res.capital.benefit)}</td><td>${ipaRows ? tblAmt(ipaRows.benefit) : "Manual review required"}</td></tr>
          <tr><td>Maximum Cap</td><td>${tblAmt(res.capital.ceiling)}</td><td>${ipaRows ? tblAmt(ipaRows.ceiling) : "—"}</td></tr>
          <tr><td>Add-ons Applicable</td><td>SC/ST, Durgam (if selected)</td><td>Not applicable unless verified</td></tr>
          <tr><td>Key Conditions</td><td>365-day filing, 3-year operation</td><td>Employment quota, phased operation certificate</td></tr>
          <tr><td>Disbursement</td><td>Lump sum</td><td>${ipaRows ? "Phased over 4 years" : "—"}</td></tr>
          <tr><td>Risks</td><td>Category mismatch, capex disallowance</td><td>Route eligibility disputes, EC delays</td></tr>
        </tbody>
      </table></div>
      <div class="footnote">Route comparison is indicative. Final route selection should be confirmed with expert review before filing.</div>`;
    }
  }

  if(res.satisfied.length){
    html += `<div class="alert-card green"><b>Conditions Satisfied</b><ul class="cond-list ok">${res.satisfied.map(s => `<li>${s}</li>`).join("")}</ul></div>`;
  }
  if(res.missing.length){
    html += `<div class="alert-card red"><b>Conditions Not Met</b><ul class="cond-list bad">${res.missing.map(s => `<li>${s}</li>`).join("")}</ul></div>`;
  }
  if(res.warnings.length){
    html += `<div class="alert-card gold"><b>Policy Advisories</b><ul>${res.warnings.map(s => `<li>${s}</li>`).join("")}</ul></div>`;
  }
  if(res.needsReview || res.route === "compare"){
    html += `<div class="alert-card gold"><b>Manual Review Recommended</b><br>This category or comparison involves policy interpretation that cannot be safely automated. Please request an expert review before filing.</div>`;
  }

  html += `<div class="box mt24"><b style="font-family:'Cormorant Garamond',serif;font-size:18px;">Key Documents Checklist</b>
    <div class="doc-grid">${res.docs.map(d => `<div class="doc-chip">${d}</div>`).join("")}</div>
  </div>`;

  html += `<div class="footnote">This report is an indicative estimate based on the inputs provided and publicly available policy records. It does not constitute approval. Final eligibility and subsidy quantum are determined solely by the AP Tourism Department.</div>`;

  out.innerHTML = html;
}

/* ============================================================
   RENDER STATIC CONTENT
   ============================================================ */
function renderAPT(){
  const wrap = document.getElementById("aptList");
  wrap.innerHTML = APT_QA.map(item => `
    <div class="premium-card qa-card">
      <h3>${item.q}</h3>
      <p>${item.a}</p>
    </div>`).join("");
}

function renderTables(){
  const a = Object.values(RULES).map(r => `
    <tr><td>${r.categoryName}</td><td>${r.clauseRef}</td><td>${tblAmt(r.minInvestment)}</td><td>${r.roomReq ?? "—"}</td><td>${r.subsidyPct}%</td><td>${tblAmt(r.ceiling)}</td><td>${r.needsReview ? "Manual review required" : (r.policyRoute === "ipa" ? "Phased disbursement" : "—")}</td></tr>`).join("");
  document.getElementById("tableA").innerHTML = a;

  const b = Object.values(RULES).filter(r => r.policyRoute === "capital").map(r => `
    <tr><td>${r.categoryName}</td><td>${tblAmt(r.minInvestment)}</td><td>${r.subsidyPct}%</td><td>${tblAmt(r.ceiling)}</td><td>Lump sum</td></tr>`).join("");
  document.getElementById("tableB").innerHTML = b;

  const c = Object.values(RULES).filter(r => r.policyRoute === "ipa").map(r => `
    <tr><td>${r.categoryName}</td><td>% of eligible investment</td><td>4 years (10/10/5/5)</td><td>${tblAmt(r.ceiling)}</td><td>Min ${r.empReq} AP-resident employees</td></tr>`).join("");
  document.getElementById("tableC").innerHTML = c;

  const dRows = [
    {c:"New Standard Hotel", e:"—", q:"Format 12 recommended", p:"Standard employee list"},
    {c:"Deluxe / 3-Star+ Hotel", e:"70% of total staff", q:"Mandatory (Clause 6.14)", p:"Format 12 + Aadhaar + AP address proof"},
    {c:"Large Tourism Project (IPA)", e:"Min. 50 employees", q:"Mandatory", p:"Format 12 + Aadhaar per employee"},
    {c:"Mega Tourism Project (IPA)", e:"Min. 100 employees", q:"Mandatory", p:"Format 12 + Aadhaar per employee"},
    {c:"Ultra-Mega Tourism Project (IPA)", e:"Min. 200 employees", q:"Mandatory", p:"Format 12 + Aadhaar per employee"}
  ];
  document.getElementById("tableD").innerHTML = dRows.map(r => `<tr><td>${r.c}</td><td>${r.e}</td><td>${r.q}</td><td>${r.p}</td></tr>`).join("");

  const eRows = [
    {d:"Building sanction plan", f:"All categories", w:"Confirms tourism-use classification", risk:"Category invalidated"},
    {d:"Final completion certificate", f:"All categories", w:"Confirms project closure", risk:"Application returned"},
    {d:"CA certificate (excl. 2.01–2.12)", f:"All categories", w:"Validates eligible capex", risk:"Capex disallowed"},
    {d:"APPCB CTO", f:"All operational projects", w:"Confirms pollution-control compliance", risk:"Filing rejected"},
    {d:"Format 12 employee list + Aadhaar", f:"Categories with employment quota", w:"Verifies AP-resident employment", risk:"Employment claim disallowed"},
    {d:"DFO written category certificate", f:"Wildlife resort categories", w:"Confirms forest-zone category", risk:"Manual review delay"},
    {d:"Heritage certification", f:"Heritage categories", w:"Confirms heritage classification", risk:"Category mismatch"}
  ];
  document.getElementById("tableE").innerHTML = eRows.map(r => `<tr><td>${r.d}</td><td>${r.f}</td><td>${r.w}</td><td>${r.risk}</td></tr>`).join("");

  document.getElementById("tableF").innerHTML = REJECTION_REASONS.map(r => `<tr><td>${r.r}</td><td>${r.w}</td><td>${r.p}</td></tr>`).join("");
}

function renderEligibility(){
  document.getElementById("eligGrid").innerHTML = ELIG_CARDS.map(c => `
    <div class="box elig-card"><h4>${c.t}</h4><p>${c.d}</p></div>`).join("");
  document.getElementById("eligWarnGrid").innerHTML = ELIG_WARNINGS.map(w => `
    <div class="warn-card">${w}</div>`).join("");
}

function renderDocuments(){
  document.getElementById("docGrid").innerHTML = DOC_BLOCKS.map(b => `
    <div class="box doc-block">
      <h4>${b.t}</h4>
      <ul>${b.items.map(i => `<li>${i}</li>`).join("")}</ul>
    </div>`).join("");
}

function renderMistakes(){
  const wrap = document.getElementById("mistakeAccordion");
  wrap.innerHTML = REJECTION_REASONS.map((m,i) => `
    <div class="accordion-item" id="mistake-${i}">
      <div class="accordion-head" onclick="toggleAccordion('mistake-${i}')">
        <div class="title-wrap">
          <span class="sev-badge ${m.sev}">${m.sev}</span>
          <h4>${m.r}</h4>
        </div>
        <span class="accordion-plus">+</span>
      </div>
      <div class="accordion-body">
        <div class="accordion-body-inner mistake-grid">
          <div><div class="col-label">Why It Causes Rejection</div><p>${m.w}</p></div>
          <div><div class="col-label">Prevention</div><p>${m.p}</p></div>
        </div>
      </div>
    </div>`).join("");
}

function renderFaq(){
  const wrap = document.getElementById("faqAccordion");
  wrap.innerHTML = FAQS.map((f,i) => `
    <div class="accordion-item" id="faq-${i}">
      <div class="accordion-head" onclick="toggleAccordion('faq-${i}')">
        <h4>${f.q}</h4>
        <span class="accordion-plus">+</span>
      </div>
      <div class="accordion-body">
        <div class="accordion-body-inner faq-body">${f.a}</div>
      </div>
    </div>`).join("");
}

function toggleAccordion(id){
  document.getElementById(id).classList.toggle("open");
}

/* ============================================================
   INIT
   ============================================================ */
renderAPT();
renderTables();
renderEligibility();
renderDocuments();
renderMistakes();
renderFaq();
goSection("overview");
