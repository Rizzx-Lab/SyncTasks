# 📋 KONTEKS PROJEK & PROMPT AI AGENT

---

# BAGIAN 1: KONTEKS PROJEK YANG SUDAH ADA

## 🏗️ Teknologi Stack

```
BACKEND:
├── Framework: Laravel 12 (PHP 8.2+)
├── ORM: Eloquent
├── Database: SQLite (development)
├── Authentication: Laravel Breeze (session-based)
├── File Storage: Local disk (public)
└── Queueing: Available (config ada)

FRONTEND:
├── Templating: Blade templates
├── CSS: Tailwind CSS 3.1.0
├── JavaScript: Alpine.js 3.4.2
├── Build Tool: Vite 7
├── Icons/Forms: Tailwind Forms Plugin
└── Styling: PostCSS + Autoprefixer

DEVELOPMENT:
├── Package Manager: Composer + npm
├── Testing Framework: PHPUnit 11.5.3
├── Code Quality: Laravel Pint (linter)
├── Database Tools: Migrations, Seeders, Factories
├── Debugging: Laravel Pail, Tinker
└── Dev Server: Concurrently (multi-process)
```

---

## 📦 Fitur yang Sudah Ada

### **1. Authentication & User Management**
```
✅ User Registration (Breeze)
✅ User Login (session-based)
✅ Password Reset (email)
✅ Email Verification
✅ Profile Edit/Update
✅ Account Delete
✅ Logout
```

### **2. Group Management**
```
✅ Create Group
   - Input: nama_kelompok, mata_pelajaran, deskripsi
   - Auto: ketua_id = auth user, kode_unik = random 6 char
   - Output: Group + GroupMember (role=ketua)

✅ Join Group dengan Kode Unik
   - Input: kode_unik (case-insensitive, uppercase convert)
   - Validation: group exist, tidak archived, user belum member
   - Output: GroupMember (role=anggota)

✅ View Group Detail
   - Show: members, tasks, messages
   - Authorization: user must be group member (role check)
   - Eager loading: members.user, tasks.members.user

✅ Archive Group
   - Authorization: hanya ketua
   - Update: is_archived=true, archived_at=now()
   - Behavior: archived group tidak bisa join lagi

✅ View Archived Group
   - Read-only view
   - Show member & task history

✅ Delete Group
   - Authorization: hanya ketua
   - Cascade: hapus semua tasks, members, messages
```

### **3. Task Management**
```
✅ Create Task
   - Input: judul, deskripsi, deadline, user_ids (array)
   - Auto: status='belum', group_id from route
   - Output: Task + TaskMember records (1 per user)
   - Authorization: hanya ketua

✅ View Task Detail
   - Show: task info, assigned users, file submissions
   - Authorization: ketua OR assigned user

✅ Edit Task (Dual Mode)
   - Ketua: edit judul, deskripsi, deadline, re-assign users
     * Sync members: add new, remove old, delete file jika dihapus
     * Trigger: recalculateStatus()
   - Anggota: upload file, add catatan
     * File upload: store to 'tasks' disk, max 10MB
     * Auto: status='menunggu' jika ada file, 'proses' jika hanya catatan
     * Trigger: recalculateStatus()

✅ Approve Task (ACC)
   - Authorization: hanya ketua
   - Action: TaskMember status = 'selesai'
   - Trigger: recalculateStatus()

✅ Reject Task (TOLAK)
   - Authorization: hanya ketua
   - Action: TaskMember status = 'proses' (back to work)
   - Trigger: recalculateStatus()

✅ Download Task File
   - Authorization: ketua OR file owner
   - Return: file download

✅ Delete Task
   - Authorization: hanya ketua
   - Cascade: delete all task files, task_members, messages

✅ Task Status Calculation (Auto)
   - Logic: recalculateStatus() method
   - IF semua member='selesai' → Task='selesai'
   - ELSE IF ada='menunggu' → Task='menunggu'
   - ELSE IF ada='proses' → Task='proses'
   - ELSE → Task='belum'
```

### **4. Messaging System**
```
✅ Fetch Messages
   - GET /groups/{group}/messages (JSON)
   - Return: messages dengan user info

✅ Send Message
   - POST /groups/{group}/messages
   - Input: pesan (text content)
   - Store: group_id, user_id, pesan, created_at
```

### **5. Profile Management**
```
✅ View/Edit Profile
✅ Update Profile (name, email)
✅ Delete Account
```

---

## 🗄️ Database Schema

### **Users Table**
```
├── id (PK)
├── name
├── email (unique)
├── email_verified_at
├── password (hashed)
├── remember_token
├── created_at, updated_at
```

### **Groups Table**
```
├── id (PK)
├── nama_kelompok
├── mata_pelajaran
├── deskripsi (nullable)
├── ketua_id (FK → users, onDelete=cascade)
├── kode_unik (unique, uppercase 6 char)
├── is_archived (boolean, default=false)
├── archived_at (timestamp, nullable)
├── created_at, updated_at
```

### **GroupMembers Table**
```
├── id (PK)
├── group_id (FK → groups, onDelete=cascade)
├── user_id (FK → users, onDelete=cascade)
├── role (enum: ketua, anggota)
├── created_at, updated_at
```

### **Tasks Table**
```
├── id (PK)
├── group_id (FK → groups, onDelete=cascade)
├── judul
├── deskripsi (nullable)
├── deadline (date)
├── status (enum: belum, proses, menunggu, selesai)
├── created_at, updated_at
```

### **TaskMembers Table (Pivot)**
```
├── id (PK)
├── task_id (FK → tasks, onDelete=cascade)
├── user_id (FK → users, onDelete=cascade)
├── status (enum: belum, proses, menunggu, selesai)
├── file_path (nullable, string)
├── file_name (nullable, string)
├── catatan (nullable, text)
├── uploaded_at (nullable, timestamp)
├── created_at, updated_at
```

### **Messages Table**
```
├── id (PK)
├── group_id (FK → groups, onDelete=cascade)
├── user_id (FK → users, onDelete=cascade)
├── pesan (text)
├── created_at, updated_at
```

---

## 🎛️ Routes yang Sudah Ada

### **Public Routes**
```
GET  /                           → Landing page
GET  /register                   → Register form
POST /register                   → Store user
GET  /login                      → Login form
POST /login                      → Auth user
GET  /forgot-password            → Password reset request
POST /forgot-password            → Send reset email
GET  /reset-password/{token}     → Password reset form
POST /reset-password             → Update password
```

### **Protected Routes (Auth Middleware)**
```
PROFILE:
GET    /profile                  → Edit profile form
PATCH  /profile                  → Update profile
DELETE /profile                  → Delete account

DASHBOARD:
GET    /dashboard                → Dashboard page

GROUPS:
GET    /groups/create            → Create group form
POST   /groups                   → Store group
GET    /groups/join              → Join group form
POST   /groups/join              → Join group
GET    /groups/{group}           → View group detail
POST   /groups/{group}/archive   → Archive group
GET    /groups/{group}/archived  → View archived group
DELETE /groups/{group}           → Delete group

TASKS:
GET    /groups/{group}/tasks/create    → Create task form
POST   /groups/{group}/tasks            → Store task
GET    /tasks/{task}/edit               → Edit/upload task form
PUT    /tasks/{task}                    → Update task
DELETE /tasks/{task}                    → Delete task
POST   /tasks/{task}/acc/{userId}       → Approve task
POST   /tasks/{task}/tolak/{userId}     → Reject task
GET    /tasks/{task}/download/{userId}  → Download file

MESSAGES:
GET    /groups/{group}/messages         → Fetch messages (JSON)
POST   /groups/{group}/messages         → Store message
```

---

## 🏛️ Controllers yang Sudah Ada

```
✅ LandingController
   └── index() → landing page view

✅ AuthenticatedSessionController (Breeze)
   ├── create() → login form
   ├── store() → authenticate user
   └── destroy() → logout

✅ RegisteredUserController (Breeze)
   ├── create() → register form
   └── store() → create user

✅ ProfileController
   ├── edit() → edit profile form
   ├── update() → update user data
   └── destroy() → delete user account

✅ GroupController
   ├── create() → create form
   ├── store() → store group + member
   ├── show() → group detail
   ├── archive() → archive group
   ├── showArchived() → archived detail
   ├── joinForm() → join form
   ├── join() → join group
   └── destroy() → delete group

✅ TaskController
   ├── create() → create form (ketua only)
   ├── store() → store task + assign
   ├── edit() → edit/upload form (dual mode)
   ├── update() → update task (dual mode)
   ├── acc() → approve (ketua only)
   ├── tolak() → reject (ketua only)
   ├── download() → download file
   └── destroy() → delete task

✅ MessageController
   ├── fetch() → JSON messages
   └── store() → store message

✅ PasswordController (Breeze)
   └── update() → update password

✅ Various Auth Controllers (Breeze default)
```

---

## 🔒 Authorization & Validation

### **Authorization Checks (dalam code)**
```
✅ Group access: user must be member (role check)
✅ Task creation: only ketua can create
✅ Task assignment: only ketua can assign
✅ Task approval: only ketua can ACC/TOLAK
✅ Task download: ketua OR file owner only
✅ Group archive: only ketua
✅ Group delete: only ketua

⚠️ MISSING:
   - Deadline must be > today (validation)
   - Cannot assign same user multiple times (validation)
   - Ketua cannot remove self from group (validation)
```

### **Input Validation (Via Request Classes)**
```
✅ ProfileUpdateRequest:
   - name, email validation

⚠️ MISSING:
   - Dedicated request classes for Group, Task
   - Validation logic in Controller directly
```

---

## 🧪 Testing Status

### **Tests yang Ada**
```
✅ tests/Feature/Auth/AuthenticationTest.php (Breeze default)
✅ tests/Feature/Auth/RegistrationTest.php (Breeze default)
✅ tests/Feature/Auth/PasswordUpdateTest.php (Breeze default)
✅ tests/Feature/Auth/PasswordResetTest.php (Breeze default)
✅ tests/Feature/Auth/PasswordConfirmationTest.php (Breeze default)
✅ tests/Feature/Auth/EmailVerificationTest.php (Breeze default)
✅ tests/Feature/ProfileTest.php (Basic profile tests)

❌ MISSING (CRITICAL):
   ❌ GroupController tests
   ❌ TaskController tests
   ❌ MessageController tests
   ❌ Task workflow tests (create→assign→approve)
   ❌ Group permission tests
   ❌ Integration tests
```

---

## 📄 Frontend Templates (Blade)

```
resources/views/
├── layouts/
│   ├── app.blade.php (main layout)
│   └── guest.blade.php (auth layout)
├── groups/
│   ├── create.blade.php
│   ├── show.blade.php (group detail)
│   ├── join.blade.php
│   └── archived-show.blade.php
├── tasks/
│   ├── create.blade.php
│   └── edit.blade.php (dual: ketua edit, anggota upload)
├── dashboard.blade.php
├── landing.blade.php
├── auth/ (Breeze default)
├── profile/ (Breeze default)
├── components/ (reusable UI)
└── welcome.blade.php
```

---

## ⚙️ Configuration

```
✅ app.php - App name, timezone, locale
✅ database.php - SQLite connection
✅ auth.php - Auth guards, providers
✅ session.php - Session driver (cookie)
✅ cache.php - Cache driver
✅ filesystems.php - Storage disks (public, local)
✅ logging.php - Logging channels
✅ queue.php - Queue driver
✅ mail.php - Mail driver
✅ services.php - External services
```

---

## 🎨 Frontend Assets

```
resources/css/
├── app.css (Tailwind imports)

resources/js/
├── app.js (Alpine.js, Axios setup)

tailwind.config.js
├── Configured dengan Tailwind Forms
└── Custom color schema

vite.config.js
├── Laravel Vite Plugin
└── Entry points configured
```

---

## 📊 Models yang Sudah Ada

```
✅ User
   ├── hasMany(GroupMember)
   ├── hasMany(Task)
   └── belongsToMany(User via GroupMember, TaskMember)

✅ Group
   ├── belongsTo(User, ketua_id)
   ├── hasMany(GroupMember)
   ├── hasMany(Task)
   └── hasMany(Message)

✅ GroupMember
   ├── belongsTo(User)
   ├── belongsTo(Group)
   └── role: ketua|anggota

✅ Task
   ├── belongsTo(Group)
   ├── hasMany(TaskMember)
   ├── belongsToMany(User via TaskMember)
   └── method: recalculateStatus()

✅ TaskMember (Pivot with extra data)
   ├── belongsTo(Task)
   ├── belongsTo(User)
   ├── status: belum|proses|menunggu|selesai
   ├── file storage
   └── catatan

✅ Message
   ├── belongsTo(Group)
   └── belongsTo(User)
```

---

## 🔧 Development Setup

```
✅ Composer scripts:
   - setup: install + migrate + build
   - dev: concurrently run server + queue + pail + vite
   - test: run phpunit

✅ Environment:
   - .env.example exists
   - Key generation ready
   - Database migrations ready

✅ Dependencies:
   - Laravel Framework 12
   - Vite 7
   - Tailwind 3.1
   - Alpine 3.4
   - Axios 1.11
```

---

## 📈 Code Statistics

```
Controllers: 6 custom + Auth default
Models: 6 + User
Migrations: 6 custom + defaults
Routes: 3 files (web, auth, console)
Views: 30+ blade templates
Tests: 7 existing (mostly default)
Lines of code: ~2000+ (excluding vendor)
```

---

# BAGIAN 2: PROMPT UNTUK AI AGENT - IMPROVEMENT SUGGESTIONS

---

# 🤖 PROMPT UNTUK AI AGENT: SYNCTASKS PROJECT IMPROVEMENT

## Konteks Ringkas
Anda mendapat tugas untuk menganalisis dan memberikan improvement suggestions untuk project Laravel "SyncTasks" - sebuah aplikasi manajemen tugas kelompok untuk UKK siswa SMKN 2 Surabaya. Project sudah functional dengan core features lengkap, tapi masih ada area yang bisa ditingkatkan untuk mencapai grade A.

Lokasi project: `c:\Users\User\synctask\`

---

## 🎯 TUGAS ANDA (DETAILED PROMPT)

Berdasarkan analisis penguji UKK yang memberikan score 79/100 (B+), identifikasi dan dokumentasikan **6 kategori improvement** dengan struktur berikut:

### **Untuk SETIAP IMPROVEMENT:**

1. **Kategori** - Nama improvement
2. **Current Score** - Score penguji untuk area ini
3. **Status Quo** - Apa yang sudah ada sekarang (dari konteks di atas)
4. **Masalah** - Apa yang kurang/bermasalah (spesifik!)
5. **Alasan Penting** - Kenapa ini perlu diperbaiki (akademis + teknis)
6. **Solusi Detail** - Langkah-langkah konkrit (dengan code examples jika perlu)
7. **Expected Result** - Apa yang akan berubah setelah fix
8. **Effort Level** - Easy / Medium / Hard
9. **Score Impact** - Perkiraan naik berapa points jika diperbaiki
10. **Priority** - 🔴 CRITICAL / 🟡 HIGH / 🟢 MEDIUM / 🔵 LOW

---

## 📋 KATEGORI IMPROVEMENT YANG PERLU DIANALISIS

### **1. TESTING SYSTEM (Current: 45/100 - CRITICAL)**

Analisis:
- [ ] Apa test yang sudah ada vs yang missing
- [ ] Jenis test apa yang dibutuhkan (unit, feature, integration)
- [ ] Test cases mana yang HARUS dibuat untuk coverage
- [ ] Contoh test code untuk GroupController, TaskController
- [ ] Workflow testing (create group → task → approve → complete)
- [ ] Edge cases yang perlu ditest
- [ ] Setup & running test di project ini
- [ ] Expected coverage percentage

Output format untuk setiap test:
```
Test: [test name]
File: tests/[path]/[TestClass].php
Purpose: [what this test validates]
Code: [example PHPUnit code]
Importance: [CRITICAL/HIGH/MEDIUM]
```

---

### **2. SECURITY HARDENING (Current: 76/100 - HIGH)**

Analisis:
- [ ] Rate limiting: where, how much, untuk action apa
  * Creating groups (prevent spam)
  * Sending messages (prevent flood)
  * File uploads (prevent storage abuse)
  * Login attempts (prevent brute force)
  
- [ ] File upload security:
  * Current: 10MB limit, type checking
  * Missing: disk strategy, access control
  * Solution: private disk + authorized download
  
- [ ] XSS Prevention:
  * Where vulnerable: Message content, catatan field
  * Solution: escaping, sanitization
  * Code examples
  
- [ ] Authorization improvements:
  * Implement Laravel Policies untuk group/task access
  * Replace inline auth checks
  * Code refactoring examples
  
- [ ] Data validation edge cases:
  * Deadline validation
  * Member duplication prevention
  * Ketua self-removal prevention
  
Output: Ranked list dengan implementation priority

---

### **3. CODE ARCHITECTURE & REFACTORING (Current: 75/100 - HIGH)**

Analisis:
- [ ] Code duplication patterns:
  * $myRole = $group->members()->where('user_id', auth()->id())->value('role');
  * Harus di-extract kemana? (Helper? Trait? Policy?)
  
- [ ] Missing design patterns:
  * Service layer untuk business logic
  * Repository pattern untuk database queries
  * Policy classes untuk authorization
  * Request classes untuk validation
  * Events untuk side effects
  
- [ ] Controller bloat:
  * Metode mana yang bisa di-extract
  * Reusable code blocks
  
- [ ] Model improvements:
  * Scope methods untuk common queries
  * Mutators/casts untuk data consistency
  * Method organization
  
- [ ] Type hints & PHP 8.2 features:
  * Current method signatures
  * Proper return types
  * Union types usage
  
Output: Refactoring roadmap dengan before/after code

---

### **4. PERFORMANCE OPTIMIZATION (Current: 72/100 - MEDIUM)**

Analisis:
- [ ] N+1 Query Problems:
  * Where dalam code ini terjadi
  * Impact: berapa query tambahan
  * Fix dengan eager loading
  
- [ ] Caching opportunities:
  * GroupMembers (static data, change rarely)
  * Task statuses
  * User permissions
  * Implementation strategy
  
- [ ] Database optimization:
  * Missing indexes (FK, frequently queried)
  * Query optimization suggestions
  * Soft delete untuk archive (bukan hard delete)
  
- [ ] Frontend optimization:
  * Asset bundling (sudah vite, cek optimization)
  * Message pagination (chat infinite scroll risk)
  * Lazy loading untuk large lists
  
Output: Before/after query analysis dengan metrics

---

### **5. VALIDATION & INPUT HANDLING (Current: 70/100 - MEDIUM)**

Analisis:
- [ ] Missing validations:
  * Deadline harus > hari ini (deadline validation)
  * Re-assign prevention (sama user 2x)
  * Ketua self-removal prevention
  * File type whitelist detail
  
- [ ] Request validation classes:
  * CreateGroupRequest
  * StoreTaskRequest
  * UpdateTaskRequest
  * SendMessageRequest
  * Code skeleton untuk masing-masing
  
- [ ] Error handling:
  * Custom exceptions (GroupNotFound, UnauthorizedException)
  * Graceful error messages
  * Edge case handling
  
- [ ] Data integrity:
  * Cascade delete testing
  * Orphaned data prevention
  * Transaction handling
  
Output: Validation rules dengan explanation

---

### **6. DOCUMENTATION & CODE QUALITY (Current: 65/100 - MEDIUM)**

Analisis:
- [ ] Database documentation:
  * Entity Relationship Diagram (ERD)
  * Migration file documentation
  * Field descriptions
  * Relationship clarity
  
- [ ] API/Routes documentation:
  * Route listing dengan parameter
  * Request/Response format
  * Authorization requirements
  * Code examples
  
- [ ] Architecture documentation:
  * System design diagram
  * Flow documentation
  * User guide
  
- [ ] Code documentation:
  * PHPDoc untuk classes/methods
  * Inline comments untuk complex logic
  * README improvements
  
- [ ] Setup documentation:
  * Installation steps
  * Configuration guide
  * Database setup
  * Development vs production
  
- [ ] Testing documentation:
  * How to run tests
  * Coverage report
  * CI/CD setup (optional)

Output: Documentation templates dengan examples

---

## 📊 OUTPUT FORMAT YANG DIHARAPKAN

Untuk setiap kategori improvement di atas, berikan struktur:

```markdown
## [IMPROVEMENT CATEGORY]

### Status Quo (Apa yang ada sekarang)
- Diambil dari konteks: [list features/code yang sudah ada]
- Score penguji: XX/100 karena [reason]

### Masalah Spesifik
- Problem #1: [detail masalah]
  * Impact: [apa akibatnya]
  * Location: [file/line jika ada]
  * Severity: [critical/high/medium]
  
- Problem #2: [detail masalah]
  [dst...]

### Alasan Penting (Kenapa Fix)
1. Akademis (untuk UKK):
   - [Penguji akan check ini]
   - [Ini nambah nilai]
   
2. Teknis:
   - [Mengurangi bugs]
   - [Meningkatkan maintainability]
   
3. Best Practices:
   - [Industry standard]
   - [Laravel conventions]

### Solusi Detail (Step-by-Step)

#### Solusi #1: [Nama solusi]
**Description:** [Apa yang akan dilakukan]
**Effort:** [Easy/Medium/Hard]
**Time:** ~[estimasi waktu]
**Steps:**
1. [Step 1]
2. [Step 2]
3. [dst...]

**Code Example:**
\`\`\`php
// Sebelum:
[bad code]

// Sesudah:
[good code]
\`\`\`

**Files to create/modify:**
- [ ] File 1 (new/modify)
- [ ] File 2 (modify)
- [ ] File 3 (new)

#### Solusi #2: [Next solution]
[format sama]

### Expected Results
- Setelah fix: [apa yang berubah]
- Testing: [bagaimana validate fix]
- Metrics: [KPI improvement]

### Priority & Score Impact
- **Priority:** 🔴 CRITICAL / 🟡 HIGH / 🟢 MEDIUM / 🔵 LOW
- **Current Score:** 45/100 (atau XX/100)
- **After Fix Score:** 75/100 (atau XX/100)
- **Score Gain:** +30 points (estimate)
- **Final Grade Impact:** B → A- atau A

### Checklist for Completion
- [ ] [Task 1]
- [ ] [Task 2]
- [ ] [Task 3]
- [ ] Tested & verified
- [ ] Documented
```

---

## 🎯 DELIVERABLES

Saya expect output berupa:

1. **Document Structure** (dapat digabung jadi 1 file besar atau 6 file terpisah):
   - 1 file = 1 improvement category
   - Atau 1 file besar dengan 6 sections
   
2. **Total Content**:
   - Minimum 2000-3000 kata per kategori
   - Code examples untuk setiap solusi
   - Clear, actionable steps
   
3. **Format**:
   - Markdown (.md file) - RECOMMENDED
   - Atau structured doc (docx/pdf)
   - Include code blocks with syntax highlighting
   
4. **Bonus** (if you want to go extra):
   - Priority matrix (quick reference)
   - Implementation roadmap (gantt/timeline)
   - Quick-start checklist
   - Before/after metrics comparison

---

## 🔍 VALIDATION CRITERIA

Output anda dianggap **GOOD** jika:

- ✅ Setiap improvement punya konteks jelas (status quo)
- ✅ Masalah spesifik & actionable (bukan general)
- ✅ Alasan teknis & akademis solid
- ✅ Solusi detail dengan code examples
- ✅ Step-by-step instructions yang jelas
- ✅ Realistic time/effort estimates
- ✅ Linked to actual project files/locations
- ✅ Shows understanding of Laravel best practices
- ✅ Score impact reasonable & justified
- ✅ Writing jelas, terstruktur, readable

---

## 🚀 NEXT STEPS SETELAH ANALYSIS

Setelah anda deliver analysis ini:
1. Student akan review per kategori
2. Prioritize mana yang mau dikerjakan dulu (likely 🔴 CRITICAL)
3. Student (dengan bantuan Copilot) akan implement
4. Re-test & verify improvements
5. Expected final score: 85-90/100 (Grade A-)

---

## 📌 IMPORTANT NOTES

- **Jangan assume student tahu**: Jelaskan seperti teaching, bukan judging
- **Practical focus**: Ini UKK, bukan production app - fokus value vs effort
- **Laravel way**: Gunakan Laravel conventions & best practices
- **Time-aware**: Student masih ada waktu terbatas, prioritize ROI
- **Code quality**: Examples harus working, tested locally jika possible
- **Scope**: Don't recommend complete rewrite atau major architecture change

---

## SIAP MEMBERIKAN OUTPUT?

Silakan lanjut dengan analisis mendalam. Saya akan menunggu output Anda untuk 6 kategori improvement ini dengan struktur di atas.

**Good luck! 💪**

