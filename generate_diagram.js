const zlib = require('zlib');
const https = require('https');
const fs = require('fs');

const plantumlText = `@startuml
title Clinic Management System - Class Diagram

skinparam classAttributeIconSize 0
skinparam packageStyle rectangle
skinparam classFontSize 11
skinparam packageFontSize 12
skinparam linetype ortho

package "Users & RBAC" {

    abstract class User <<abstract>> {
        - id : bigint
        - name : String
        - email : String
        - phone : String
        - passwordHash : String
        - role : enum[patient,doctor,nurse,admin,management,receptionist]
        - gender : enum[male,female]
        - dateOfBirth : Date
        - address : String
        - isActive : Boolean
        - profilePhoto : String
        - forcePasswordChange : Boolean
        - failedLoginAttempts : Integer
        - lockedUntil : DateTime
        - bookingBlockedUntil : DateTime
        + login()
        + logout()
        + isLocked() : Boolean
        + isBookingBlocked() : Boolean
    }

    class Doctor {
        - specialty : String
        - licenseNumber : String
        - experienceYears : Integer
        - consultationFee : Decimal
        - bio : String
        - department : String
    }

    class Nurse {
        - department : String
        - canViewRecords : Boolean
        - canUpdateRecords : Boolean
    }

    class Patient {
        - bloodType : enum[A+,A-,B+,B-,O+,O-,AB+,AB-]
        - allergies : String
        - chronicDiseases : String
        - emergencyContactName : String
        - emergencyContactPhone : String
        - insuranceProvider : String
        - insuranceNumber : String
    }

    class AdministrativeStaff {
    }

    class ManagementStaff {
        + viewReports()
        + viewAnalytics()
    }

    User <|-- Doctor
    User <|-- Nurse
    User <|-- Patient
    User <|-- AdministrativeStaff
    User <|-- ManagementStaff
}

package "Appointments & Scheduling" {

    class Appointment {
        - id : bigint
        - appointmentDate : Date
        - appointmentTime : Time
        - status : enum[pending,confirmed,cancelled,completed,checked_in,pending_reassignment]
        - patientNotes : String
        - doctorNotes : String
        - cancellationReason : String
        - cancelledAt : DateTime
        - reassignmentReason : String
        + reschedule()
        + cancel()
    }

    class WorkingHour {
        - id : bigint
        - dayOfWeek : enum[monday,tuesday,wednesday,thursday,friday,saturday,sunday]
        - startTime : Time
        - endTime : Time
        - isAvailable : Boolean
    }

    class MedicalService {
        - id : bigint
        - name : String
        - department : String
        - description : String
        - price : Decimal
        - icon : String
        - isActive : Boolean
    }
}

package "Medical Records" {

    class MedicalRecord {
        - id : bigint
        - diagnosis : String
        - prescription : String
        - treatmentPlan : String
        - vitalSigns : JSON
        - notes : String
        - isPreliminary : Boolean
        - createdAt : DateTime
        - updatedAt : DateTime
    }
}

package "Accounting" {

    class FinancialDocument {
        - id : bigint
        - documentNumber : String
        - type : enum[invoice,bill,payment,refund]
        - amount : Decimal
        - status : enum[pending,paid,overdue,cancelled]
        - description : String
        - dueDate : Date
        - paidAt : DateTime
    }
}

package "Referrals" {

    class Referral {
        - id : bigint
        - referralNotes : String
        - status : enum[pending,accepted,declined]
        - createdAt : DateTime
    }
}

package "Audit & Notifications" {

    class ActivityLog {
        - id : bigint
        - action : String
        - description : String
        - modelType : String
        - modelId : bigint
        - oldValues : JSON
        - newValues : JSON
        - ipAddress : String
        - userAgent : String
        - createdAt : DateTime
        + record()
    }

    class Notification {
        - id : UUID
        - type : String
        - notifiableType : String
        - notifiableId : bigint
        - data : JSON
        - readAt : DateTime
        - createdAt : DateTime
    }
}

Doctor    "1" --> "0..*" Appointment     : handles
Patient   "1" --> "0..*" Appointment     : books
Doctor    "1" --> "0..*" WorkingHour     : has schedule
Appointment "*" --> "1"  MedicalService  : uses
Appointment "1" *-- "0..1" MedicalRecord : final record
Appointment "1" *-- "0..1" MedicalRecord : nurse assessment
Appointment "1" *-- "0..1" FinancialDocument : generates
Doctor    "1" --> "0..*" MedicalRecord   : writes
Nurse     "1" --> "0..*" MedicalRecord   : updates
Patient   "1" --> "0..*" MedicalRecord   : owns
Doctor    "1" --> "0..*" Referral        : sends
Doctor    "1" --> "0..*" Referral        : receives
Patient   "1" --> "0..*" Referral        : subject of
Referral  "*" --> "0..1" Appointment     : linked to
AdministrativeStaff "1" --> "0..*" FinancialDocument : creates
User      "1" --> "0..*" ActivityLog     : generates
User      "1" --> "0..*" Notification    : receives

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

console.log('Generating diagram...');

https.get(url, (res) => {
    if (res.statusCode !== 200) {
        console.error('Error: status', res.statusCode);
        return;
    }
    const chunks = [];
    res.on('data', (chunk) => chunks.push(chunk));
    res.on('end', () => {
        const outputPath = 'class_diagram.png';
        fs.writeFileSync(outputPath, Buffer.concat(chunks));
        console.log('Done! Saved to: ' + outputPath);
    });
}).on('error', (err) => {
    console.error('Request failed:', err.message);
});
