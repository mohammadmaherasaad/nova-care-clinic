const zlib = require('zlib');
const https = require('https');
const fs = require('fs');

const plantumlText = `@startuml
title Clinic Management System - Entity Relationship Diagram

skinparam linetype ortho

entity "users" as users {
  * id : bigint <<PK>>
  --
  * name : varchar
  * email : varchar <<unique>>
  phone : varchar(20)
  * role : enum[patient,doctor,nurse,\\nadmin,management,receptionist]
  gender : enum[male,female]
  date_of_birth : date
  address : text
  * is_active : boolean
  profile_photo : varchar
  booking_blocked_until : timestamp
  * force_password_change : boolean
  * failed_login_attempts : integer
  locked_until : timestamp
  insurance_provider : varchar
  insurance_number : varchar
  * password : varchar
  * created_at : timestamp
  * updated_at : timestamp
}

entity "doctor_profiles" as dp {
  * id : bigint <<PK>>
  --
  * user_id : bigint <<FK>>
  * specialty : varchar
  license_number : varchar
  * experience_years : integer
  * consultation_fee : decimal(8,2)
  bio : text
  department : varchar
  profile_image : varchar
  * created_at : timestamp
  * updated_at : timestamp
}

entity "nurse_profiles" as np {
  * id : bigint <<PK>>
  --
  * user_id : bigint <<FK>>
  department : varchar
  * can_view_records : boolean
  * can_update_records : boolean
  profile_image : varchar
  * created_at : timestamp
  * updated_at : timestamp
}

entity "patient_profiles" as pp {
  * id : bigint <<PK>>
  --
  * user_id : bigint <<FK>>
  blood_type : enum[A+,A-,B+,B-,O+,O-,AB+,AB-]
  allergies : text
  chronic_diseases : text
  emergency_contact_name : varchar
  emergency_contact_phone : varchar(20)
  insurance_provider : varchar
  insurance_number : varchar
  * created_at : timestamp
  * updated_at : timestamp
}

entity "medical_services" as ms {
  * id : bigint <<PK>>
  --
  * name : varchar
  * department : varchar
  description : text
  * price : decimal(8,2)
  * icon : varchar
  * is_active : boolean
  * created_at : timestamp
  * updated_at : timestamp
}

entity "working_hours" as wh {
  * id : bigint <<PK>>
  --
  * user_id : bigint <<FK>>
  * day_of_week : enum[monday,tuesday,\\nwednesday,thursday,friday,\\nsaturday,sunday]
  * start_time : time
  * end_time : time
  * is_available : boolean
  * created_at : timestamp
  * updated_at : timestamp
}

entity "appointments" as appt {
  * id : bigint <<PK>>
  --
  * patient_id : bigint <<FK>>
  * doctor_id : bigint <<FK>>
  service_id : bigint <<FK>>
  * appointment_date : date
  * appointment_time : time
  * status : enum[pending,confirmed,cancelled,\\ncompleted,checked_in,pending_reassignment]
  patient_notes : text
  doctor_notes : text
  created_by : bigint <<FK>>
  cancelled_by : bigint <<FK>>
  cancellation_reason : text
  cancelled_at : timestamp
  reassigned_from_doctor_id : bigint <<FK>>
  reassignment_reason : text
  * created_at : timestamp
  * updated_at : timestamp
}

entity "medical_records" as mr {
  * id : bigint <<PK>>
  --
  * patient_id : bigint <<FK>>
  * doctor_id : bigint <<FK>>
  appointment_id : bigint <<FK>>
  diagnosis : text
  prescription : text
  treatment_plan : text
  vital_signs : json
  notes : text
  updated_by : bigint <<FK>>
  * is_preliminary : boolean
  * created_at : timestamp
  * updated_at : timestamp
}

entity "financial_documents" as fd {
  * id : bigint <<PK>>
  --
  patient_id : bigint <<FK>>
  appointment_id : bigint <<FK>>
  * document_number : varchar <<unique>>
  * type : enum[invoice,bill,payment,refund]
  * amount : decimal(10,2)
  * status : enum[pending,paid,overdue,cancelled]
  description : text
  due_date : date
  paid_at : timestamp
  created_by : bigint <<FK>>
  * created_at : timestamp
  * updated_at : timestamp
}

entity "referrals" as ref {
  * id : bigint <<PK>>
  --
  * from_doctor_id : bigint <<FK>>
  * to_doctor_id : bigint <<FK>>
  * patient_id : bigint <<FK>>
  appointment_id : bigint <<FK>>
  * referral_notes : text
  * status : enum[pending,accepted,declined]
  * created_at : timestamp
  * updated_at : timestamp
}

entity "activity_logs" as al {
  * id : bigint <<PK>>
  --
  user_id : bigint <<FK>>
  * action : varchar
  description : text
  model_type : varchar
  model_id : bigint
  old_values : json
  new_values : json
  ip_address : varchar(45)
  user_agent : varchar
  * created_at : timestamp
}

entity "notifications" as notif {
  * id : uuid <<PK>>
  --
  * type : varchar
  * notifiable_type : varchar
  * notifiable_id : bigint <<FK>>
  * data : text
  read_at : timestamp
  * created_at : timestamp
  * updated_at : timestamp
}

' === Relationships ===

users          ||--o|  dp    : "1 user / 0..1 doctor profile"
users          ||--o|  np    : "1 user / 0..1 nurse profile"
users          ||--o|  pp    : "1 user / 0..1 patient profile"
users          ||--o{  wh    : "1 user / many working hours"
users          ||--o{  al    : "1 user / many activity logs"
users          ||--o{  notif : "1 user / many notifications"

users          ||--o{  appt  : "patient books appointments"
users          ||--o{  appt  : "doctor handles appointments"

ms             ||--o{  appt  : "1 service / many appointments"

appt           ||--o{  mr    : "1 appointment / many records"
appt           ||--o|  fd    : "1 appointment / 0..1 invoice"
appt           ||--o{  ref   : "1 appointment / many referrals"

users          ||--o{  mr    : "patient owns records"
users          ||--o{  mr    : "doctor writes records"

users          ||--o{  fd    : "patient has invoices"
users          ||--o{  ref   : "doctor sends referrals"
users          ||--o{  ref   : "doctor receives referrals"
users          ||--o{  ref   : "patient subject of referrals"

@enduml`;

const encode6bit = (b) => {
    if (b < 10) return String.fromCharCode(48 + b);
    b -= 10;
    if (b < 26) return String.fromCharCode(65 + b);
    b -= 26;
    if (b < 26) return String.fromCharCode(97 + b);
    b -= 26;
    if (b === 0) return '-';
    if (b === 1) return '_';
    return '?';
};

const append3bytes = (b1, b2, b3) => {
    const c1 = b1 >> 2;
    const c2 = ((b1 & 0x3) << 4) | (b2 >> 4);
    const c3 = ((b2 & 0xF) << 2) | (b3 >> 6);
    const c4 = b3 & 0x3F;
    return encode6bit(c1 & 0x3F) + encode6bit(c2 & 0x3F) + encode6bit(c3 & 0x3F) + encode6bit(c4 & 0x3F);
};

const encode = (data) => {
    let r = '';
    for (let i = 0; i < data.length; i += 3) {
        if (i + 2 === data.length) {
            r += append3bytes(data[i], data[i+1], 0);
        } else if (i + 1 === data.length) {
            r += append3bytes(data[i], 0, 0);
        } else {
            r += append3bytes(data[i], data[i+1], data[i+2]);
        }
    }
    return r;
};

const deflated = zlib.deflateRawSync(Buffer.from(plantumlText, 'utf8'), { level: 9 });
const encoded = encode(deflated);
const url = `https://www.plantuml.com/plantuml/png/${encoded}`;

console.log('Generating ERD...');

https.get(url, (res) => {
    if (res.statusCode !== 200) {
        console.error('Error: status', res.statusCode);
        return;
    }
    const chunks = [];
    res.on('data', (chunk) => chunks.push(chunk));
    res.on('end', () => {
        fs.writeFileSync('erd_diagram.png', Buffer.concat(chunks));
        console.log('Done! Saved to: erd_diagram.png');
    });
}).on('error', (err) => {
    console.error('Request failed:', err.message);
});
