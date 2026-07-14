import https from 'https';
import fs    from 'fs';

/* Compact coordinates — all nodes pinned, output = SVG (no pixel limit) */

const dotCode = `graph ChenERD {
    graph [fontname="Helvetica" fontsize=11 splines=true bgcolor="#FFFFFF"]
    node  [fontname="Helvetica" fontsize=9  margin="0.09,0.05"]
    edge  [fontname="Helvetica Bold" fontsize=8 fontcolor="#222" color="#777"]

    /* ═══ ENTITIES  w=0.95in h=0.38in ═══
       Cols x: 130, 310, 490, 690, 890
       Rows y: 380(top) 240(mid) 100(bot)          */
    DOCTOR_PROFILES  [pos="130,380!" shape=rectangle style="filled,bold" fillcolor="#0E6655" fontcolor=white label="DOCTOR_PROFILES"     width=0.95 height=0.38]
    NURSE_PROFILES   [pos="130,240!" shape=rectangle style="filled,bold" fillcolor="#0E6655" fontcolor=white label="NURSE_PROFILES"      width=0.95 height=0.38]
    PATIENT_PROFILES [pos="130,100!" shape=rectangle style="filled,bold" fillcolor="#0E6655" fontcolor=white label="PATIENT_PROFILES"    width=0.95 height=0.38]
    USERS            [pos="310,240!" shape=rectangle style="filled,bold" fillcolor="#1A5276" fontcolor=white label="USERS"               width=0.88 height=0.38]
    WORKING_HOURS    [pos="490,380!" shape=rectangle style="filled,bold" fillcolor="#1B4F72" fontcolor=white label="WORKING_HOURS"       width=0.95 height=0.38]
    APPOINTMENTS     [pos="490,240!" shape=rectangle style="filled,bold" fillcolor="#922B21" fontcolor=white label="APPOINTMENTS"        width=0.98 height=0.38]
    REFERRALS        [pos="490,100!" shape=rectangle style="filled,bold" fillcolor="#784212" fontcolor=white label="REFERRALS"           width=0.88 height=0.38]
    MEDICAL_SERVICES [pos="690,380!" shape=rectangle style="filled,bold" fillcolor="#145A32" fontcolor=white label="MEDICAL_SERVICES"    width=1.02 height=0.38]
    MEDICAL_RECORDS  [pos="690,240!" shape=rectangle style="filled,bold" fillcolor="#6C3483" fontcolor=white label="MEDICAL_RECORDS"     width=1.00 height=0.38]
    FINANCIAL_DOCS   [pos="690,100!" shape=rectangle style="filled,bold" fillcolor="#7D6608" fontcolor=white label="FINANCIAL_DOCUMENTS" width=1.10 height=0.38]

    /* ═══ RELATIONSHIPS  w=0.82in h=0.62in ═══ */
    R_HAS_DOC   [pos="220,380!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="HAS\nDOCTOR\nPROFILE"  width=0.82 height=0.72]
    R_HAS_NUR   [pos="220,240!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="HAS\nNURSE\nPROFILE"   width=0.82 height=0.72]
    R_HAS_PAT   [pos="220,100!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="HAS\nPATIENT\nPROFILE" width=0.82 height=0.72]
    R_SCHEDULE  [pos="400,380!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="HAS\nSCHEDULE"         width=0.78 height=0.62]
    R_BOOKS     [pos="400,310!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="BOOKS"                  width=0.72 height=0.58]
    R_TREATS    [pos="400,240!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="TREATS"                 width=0.72 height=0.58]
    R_SENDS     [pos="400,170!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="SENDS\nREFERRAL"        width=0.80 height=0.62]
    R_RECEIVES  [pos="400,100!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="RECEIVES\nREFERRAL"     width=0.90 height=0.62]
    R_USES      [pos="590,330!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="USES\nSERVICE"          width=0.78 height=0.58]
    R_HAS_REC   [pos="590,240!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="HAS\nRECORD"            width=0.72 height=0.58]
    R_GENERATES [pos="590,145!" shape=diamond style="filled,bold" fillcolor="#F1C40F" fontcolor="#1A1A1A" label="GENERATES\nINVOICE"     width=0.90 height=0.62]

    /* ═══ ATTRIBUTES — DOCTOR_PROFILES  (left, x=20) ═══ */
    DP_id   [pos="20,440!" shape=ellipse style=filled fillcolor="#0E6655" fontcolor=white  label="profile_id (PK)"  width=0.90 height=0.32]
    DP_spec [pos="20,408!" shape=ellipse style=filled fillcolor="#A9DFBF" label="specialty"        width=0.76 height=0.30]
    DP_lic  [pos="20,376!" shape=ellipse style=filled fillcolor="#A9DFBF" label="license_number"   width=0.90 height=0.30]
    DP_fee  [pos="20,344!" shape=ellipse style=filled fillcolor="#A9DFBF" label="consultation_fee" width=0.98 height=0.30]
    DP_dept [pos="20,314!" shape=ellipse style=filled fillcolor="#A9DFBF" label="department"       width=0.76 height=0.30]
    DOCTOR_PROFILES -- DP_id;  DOCTOR_PROFILES -- DP_spec
    DOCTOR_PROFILES -- DP_lic; DOCTOR_PROFILES -- DP_fee; DOCTOR_PROFILES -- DP_dept

    /* ═══ ATTRIBUTES — NURSE_PROFILES ═══ */
    NP_id   [pos="20,290!" shape=ellipse style=filled fillcolor="#0E6655" fontcolor=white  label="profile_id (PK)"    width=0.90 height=0.32]
    NP_dept [pos="20,260!" shape=ellipse style=filled fillcolor="#A9DFBF" label="department"          width=0.76 height=0.30]
    NP_view [pos="20,230!" shape=ellipse style=filled fillcolor="#A9DFBF" label="can_view_records"    width=0.92 height=0.30]
    NP_upd  [pos="20,200!" shape=ellipse style=filled fillcolor="#A9DFBF" label="can_update_records"  width=0.98 height=0.30]
    NURSE_PROFILES -- NP_id;  NURSE_PROFILES -- NP_dept
    NURSE_PROFILES -- NP_view; NURSE_PROFILES -- NP_upd

    /* ═══ ATTRIBUTES — PATIENT_PROFILES ═══ */
    PP_id  [pos="20,155!" shape=ellipse style=filled fillcolor="#0E6655" fontcolor=white  label="profile_id (PK)"    width=0.90 height=0.32]
    PP_bt  [pos="20,125!" shape=ellipse style=filled fillcolor="#A9DFBF" label="blood_type"         width=0.76 height=0.30]
    PP_alg [pos="20,95!"  shape=ellipse style=filled fillcolor="#A9DFBF" label="allergies"          width=0.70 height=0.30]
    PP_chr [pos="20,65!"  shape=ellipse style=filled fillcolor="#A9DFBF" label="chronic_diseases"   width=0.90 height=0.30]
    PP_ins [pos="20,35!"  shape=ellipse style=filled fillcolor="#A9DFBF" label="insurance_provider" width=0.98 height=0.30]
    PATIENT_PROFILES -- PP_id;  PATIENT_PROFILES -- PP_bt;  PATIENT_PROFILES -- PP_alg
    PATIENT_PROFILES -- PP_chr; PATIENT_PROFILES -- PP_ins

    /* ═══ ATTRIBUTES — USERS  (above, y>240) ═══ */
    U_id     [pos="270,340!" shape=ellipse style=filled fillcolor="#1A5276" fontcolor=white  label="user_id (PK)" width=0.84 height=0.32]
    U_name   [pos="340,330!" shape=ellipse style=filled fillcolor="#AED6F1" label="name"          width=0.62 height=0.30]
    U_email  [pos="270,305!" shape=ellipse style=filled fillcolor="#AED6F1" label="email"         width=0.68 height=0.30]
    U_role   [pos="340,295!" shape=ellipse style=filled fillcolor="#AED6F1" label="role"          width=0.58 height=0.30]
    U_phone  [pos="305,270!" shape=ellipse style=filled fillcolor="#AED6F1" label="phone"         width=0.62 height=0.30]
    USERS -- U_id;    USERS -- U_name;  USERS -- U_email
    USERS -- U_role;  USERS -- U_phone

    /* ═══ ATTRIBUTES — WORKING_HOURS  (above) ═══ */
    WH_id    [pos="445,450!" shape=ellipse style=filled fillcolor="#1B4F72" fontcolor=white  label="hour_id (PK)" width=0.84 height=0.32]
    WH_day   [pos="540,448!" shape=ellipse style=filled fillcolor="#AED6F1" label="day_of_week" width=0.80 height=0.30]
    WH_start [pos="445,418!" shape=ellipse style=filled fillcolor="#AED6F1" label="start_time"  width=0.78 height=0.30]
    WH_end   [pos="540,415!" shape=ellipse style=filled fillcolor="#AED6F1" label="end_time"    width=0.70 height=0.30]
    WORKING_HOURS -- WH_id;   WORKING_HOURS -- WH_day
    WORKING_HOURS -- WH_start; WORKING_HOURS -- WH_end

    /* ═══ ATTRIBUTES — APPOINTMENTS  (above) ═══ */
    A_id     [pos="490,338!" shape=ellipse style=filled fillcolor="#922B21" fontcolor=white  label="appointment_id (PK)" width=1.06 height=0.32]
    A_date   [pos="437,313!" shape=ellipse style=filled fillcolor="#FADBD8" label="appointment_date" width=0.94 height=0.30]
    A_time   [pos="543,313!" shape=ellipse style=filled fillcolor="#FADBD8" label="appointment_time" width=0.94 height=0.30]
    A_status [pos="437,285!" shape=ellipse style=filled fillcolor="#FADBD8" label="status"           width=0.62 height=0.30]
    A_notes  [pos="543,285!" shape=ellipse style=filled fillcolor="#FADBD8" label="patient_notes"    width=0.84 height=0.30]
    APPOINTMENTS -- A_id;     APPOINTMENTS -- A_date;   APPOINTMENTS -- A_time
    APPOINTMENTS -- A_status; APPOINTMENTS -- A_notes

    /* ═══ ATTRIBUTES — REFERRALS  (below) ═══ */
    RF_id    [pos="490,52!" shape=ellipse style=filled fillcolor="#784212" fontcolor=white  label="referral_id (PK)" width=0.88 height=0.32]
    RF_notes [pos="432,24!" shape=ellipse style=filled fillcolor="#FAE5D3" label="referral_notes"  width=0.86 height=0.30]
    RF_stat  [pos="548,24!" shape=ellipse style=filled fillcolor="#FAE5D3" label="status"          width=0.62 height=0.30]
    REFERRALS -- RF_id; REFERRALS -- RF_notes; REFERRALS -- RF_stat

    /* ═══ ATTRIBUTES — MEDICAL_SERVICES  (right) ═══ */
    MS_id    [pos="802,416!" shape=ellipse style=filled fillcolor="#145A32" fontcolor=white  label="service_id (PK)" width=0.88 height=0.32]
    MS_name  [pos="802,386!" shape=ellipse style=filled fillcolor="#A9DFBF" label="name"        width=0.62 height=0.30]
    MS_dept  [pos="802,356!" shape=ellipse style=filled fillcolor="#A9DFBF" label="department"  width=0.76 height=0.30]
    MS_price [pos="802,326!" shape=ellipse style=filled fillcolor="#A9DFBF" label="price"       width=0.62 height=0.30]
    MEDICAL_SERVICES -- MS_id;   MEDICAL_SERVICES -- MS_name
    MEDICAL_SERVICES -- MS_dept; MEDICAL_SERVICES -- MS_price

    /* ═══ ATTRIBUTES — MEDICAL_RECORDS  (right) ═══ */
    MR_id    [pos="802,278!" shape=ellipse style=filled fillcolor="#6C3483" fontcolor=white  label="record_id (PK)"  width=0.84 height=0.32]
    MR_diag  [pos="802,248!" shape=ellipse style=filled fillcolor="#E8DAEF" label="diagnosis"     width=0.76 height=0.30]
    MR_pres  [pos="802,218!" shape=ellipse style=filled fillcolor="#E8DAEF" label="prescription"  width=0.84 height=0.30]
    MR_plan  [pos="802,188!" shape=ellipse style=filled fillcolor="#E8DAEF" label="treatment_plan" width=0.90 height=0.30]
    MR_vital [pos="802,158!" shape=ellipse style=filled fillcolor="#E8DAEF" label="vital_signs"   width=0.78 height=0.30]
    MEDICAL_RECORDS -- MR_id;   MEDICAL_RECORDS -- MR_diag; MEDICAL_RECORDS -- MR_pres
    MEDICAL_RECORDS -- MR_plan; MEDICAL_RECORDS -- MR_vital

    /* ═══ ATTRIBUTES — FINANCIAL_DOCUMENTS  (right) ═══ */
    FD_id   [pos="802,138!" shape=ellipse style=filled fillcolor="#7D6608" fontcolor=white  label="doc_id (PK)"    width=0.80 height=0.32]
    FD_num  [pos="802,108!" shape=ellipse style=filled fillcolor="#FCF3CF" label="document_number" width=0.98 height=0.30]
    FD_amt  [pos="802,78!"  shape=ellipse style=filled fillcolor="#FCF3CF" label="amount"          width=0.62 height=0.30]
    FD_stat [pos="802,48!"  shape=ellipse style=filled fillcolor="#FCF3CF" label="status"          width=0.62 height=0.30]
    FD_type [pos="802,18!"  shape=ellipse style=filled fillcolor="#FCF3CF" label="type"            width=0.58 height=0.30]
    FINANCIAL_DOCS -- FD_id;  FINANCIAL_DOCS -- FD_num; FINANCIAL_DOCS -- FD_amt
    FINANCIAL_DOCS -- FD_stat; FINANCIAL_DOCS -- FD_type

    /* ═══ RELATIONSHIP EDGES ═══ */
    DOCTOR_PROFILES  -- R_HAS_DOC  [label=" 1 "]; R_HAS_DOC  -- USERS [label=" 1 "]
    NURSE_PROFILES   -- R_HAS_NUR  [label=" 1 "]; R_HAS_NUR  -- USERS [label=" 1 "]
    PATIENT_PROFILES -- R_HAS_PAT  [label=" 1 "]; R_HAS_PAT  -- USERS [label=" 1 "]

    USERS -- R_BOOKS    [label=" 1 "]; R_BOOKS    -- APPOINTMENTS [label=" N "]
    USERS -- R_TREATS   [label=" 1 "]; R_TREATS   -- APPOINTMENTS [label=" N "]
    USERS -- R_SCHEDULE [label=" 1 "]; R_SCHEDULE -- WORKING_HOURS [label=" N "]
    USERS -- R_SENDS    [label=" 1 "]; R_SENDS    -- REFERRALS [label=" N "]
    USERS -- R_RECEIVES [label=" 1 "]; R_RECEIVES -- REFERRALS [label=" N "]

    APPOINTMENTS -- R_USES      [label=" N "]; R_USES      -- MEDICAL_SERVICES [label=" 1 "]
    APPOINTMENTS -- R_HAS_REC   [label=" 1 "]; R_HAS_REC   -- MEDICAL_RECORDS  [label=" N "]
    APPOINTMENTS -- R_GENERATES [label=" 1 "]; R_GENERATES -- FINANCIAL_DOCS   [label=" 1 "]
}`;

fs.writeFileSync('chen_erd.dot', dotCode, 'utf8');
console.log('DOT saved → chen_erd.dot');

// Try SVG format — no pixel limit
const body    = JSON.stringify({ graph: dotCode, format: 'svg', layout: 'neato' });
const options = {
    hostname: 'quickchart.io',
    path:     '/graphviz',
    method:   'POST',
    headers: { 'Content-Type': 'application/json', 'Content-Length': Buffer.byteLength(body) },
};

console.log('Rendering as SVG (no pixel limit) …');
const req = https.request(options, (res) => {
    const chunks = [];
    res.on('data', c => chunks.push(c));
    res.on('end', () => {
        const buf = Buffer.concat(chunks);
        const text = buf.toString('utf8', 0, 200);
        if (text.includes('Error') || text.includes('error')) {
            console.error('API error:', text);
            return;
        }
        if (text.startsWith('<svg') || text.startsWith('<?xml')) {
            fs.writeFileSync('chen_erd.svg', buf);
            console.log(`Done SVG! ${res.statusCode} | ${(buf.length/1024).toFixed(1)} KB | chen_erd.svg`);
        } else {
            // Might still be PNG
            fs.writeFileSync('chen_erd.png', buf);
            console.log(`Done PNG! ${res.statusCode} | ${(buf.length/1024).toFixed(1)} KB | chen_erd.png`);
        }
    });
});
req.on('error', e => console.error(e.message));
req.write(body);
req.end();
