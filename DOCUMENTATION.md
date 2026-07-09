# Student Attendance System — Full Documentation

This document explains **what the software does**, **how to set it up**, **the full workflow**, and **what every file and piece of code is for**.

---

## 1. What Is This Software?

A simple **PHP + MySQL** web application for taking class attendance at KIUT.

There are two roles:

| Role | Who uses it | What they can do |
|------|-------------|------------------|
| **Student** | Students in class | Register themselves, check in (self or others), view who is present |
| **Lecturer** | Teacher | Add students, watch live check-ins, remove wrong entries, finalize attendance, view records |

There is **no login system**. The user picks **Student** or **Lecturer** on the home page.

---

## 2. Where To Start (Setup)

### Requirements
- PHP (8.x)
- MySQL / MariaDB
- Apache web server (or PHP built-in server for testing, so even XAMPP, WAMP, LAMP)

### Step 1 — Put files in the web folder
All project files live in:
```
for linux:
/var/www/html/Attendance/

for window:
mnajua sehemu yenu mnapowekaga php programs, kwenye local disk sijui afu xampp afu .....
```

### Step 2 — Create the database
Open MySQL and run `attendance.sql`:
```sql
CREATE DATABASE attendance_db;
-- then create students and attendance tables
```
Or import the sql file into the mysql database you are using

### Step 3 — Set database connection
Edit `config/db.php` and put your MySQL username, password, and database name.

### Step 4 — Open in browser
```
http://localhost/Attendance/
```
Or with PHP built-in server, open the terminal do the following:

- write codes to allocate yourself towards the Attendance folder
- write `php -S localhost:8000` and press enter

Then open: `http://localhost:8000/`

### Step 5 — (Optional) Import many students
Use `import_students.sql` to import the student names and registration number details into your attendance_db database

---

## 3. Project File Structure

| File / Folder | Purpose |
|---------------|---------|
| `index.php` | Home page — choose Student or Lecturer |
| `student.php` | Student menu |
| `lecturer.php` | Lecturer menu |
| `register.php` | Student self-registration |
| `student_mark.php` | Student check-in (checkboxes) |
| `add_student.php` | Lecturer adds a student |
| `mark_attendance.php` | Lecturer live check-in list + Save |
| `attendance.php` | View attendance records |
| `delete.php` | Deletes one attendance record |
| `config/db.php` | Database connection settings |
| `css/style.css` | All page styling |
| `script.js` | Background slideshow + delete confirmation |
| `attendance.sql` | Database structure (run once to set up) |
| `import_students.sql` | Bulk student import (optional) |
| `*.jpeg` / `*.jpg` | Background slideshow photos |

---

## 4. Database Structure

### Table: `students`
Stores every student in the system.

| Column | Type | Meaning |
|--------|------|---------|
| `id` | INT | Unique student ID (auto-generated) |
| `name` | VARCHAR(100) | Full name |
| `reg_no` | VARCHAR(30) | Registration number |

### Table: `attendance`
Stores attendance records.

| Column | Type | Meaning |
|--------|------|---------|
| `id` | INT | Unique attendance record ID |
| `student_id` | INT | Links to `students.id` |
| `status` | VARCHAR(10) | `Present` or `Absent` |
| `attendance_date` | DATE | Date of attendance (e.g. 2026-07-09) |
| `marked_by` | VARCHAR | 
**Relationship:** One student can have many attendance records (one per day).

---

## 5. Full Workflow (Start to Finish)

### A. Student Workflow

**Navigation path:**

1. `index.php` — home page
2. Click **Student** → goes to `student.php`
3. From the student menu:
   - **Register** → `register.php`
   - **Mark Attendance** → `student_mark.php`
   - **View Attendance** → `attendance.php?role=student`

#### Step-by-step (typical class day)

1. **Student opens the app** → picks **Student**
2. **New student?** → goes to **Register**, enters name + registration number → saved to `students` table
3. **Class starts** → goes to **Mark Attendance**
4. **Ticks checkbox** next to their name (or another student's name)
   - Form submits immediately (no Save button)
   - Record saved as **Present** for today's date
   - Checkbox becomes locked (cannot check twice)
5. **Student can view** → **View Attendance** shows all students marked **Present** (read-only, no Delete button)

---

### B. Lecturer Workflow

**Navigation path:**

1. `index.php` — home page
2. Click **Lecturer** → goes to `lecturer.php`
3. From the lecturer menu:
   - **Add Student** → `add_student.php`
   - **Mark Attendance** → `mark_attendance.php`
   - **View Attendance** → `attendance.php?role=lecturer`

#### Step-by-step (typical class day)

1. **Lecturer opens the app** → picks **Lecturer**
2. **(Optional) Add students** → **Add Student** if not yet registered
3. **Opens Mark Attendance** → sees live list area at the top
4. **As students check in** from their phones/computers:
   - Lecturer clicks **Refresh**
   - Checked-in students appear (name + registration number)
5. **Wrong check-in?** → Lecturer clicks **Delete** next to that student
6. **When class is done and lecturer is satisfied** → clicks **Save**
   - Students who never checked in are marked **Absent** for today
   - Lecturer is redirected to **View Attendance**
7. **View Attendance** → shows all **Present** students with Delete option (lecturer only)

---

## 6. Page-by-Page Code Explanation

---

### `index.php` — Home Page (START HERE)

**Purpose:** Entry point. User chooses role.

| Code | What it does |
|------|--------------|
| `<link rel="stylesheet" href="css/style.css">` | Loads styling (font, container, background) |
| `<div class="container">` | White box in the middle of the screen |
| `<a href="student.php">Student</a>` | Button-link to student menu |
| `<a href="lecturer.php">Lecturer</a>` | Button-link to lecturer menu |
| `<script src="script.js"></script>` | Loads background slideshow on every page |

**No PHP logic** — this is pure HTML. It only shows links.

---

### `student.php` — Student Menu

**Purpose:** Hub for all student actions.

| Code | What it does |
|------|--------------|
| `attendance.php?role=student` | Opens view page in **student mode** (no Delete column) |
| `register.php` | Student adds themselves to the database |
| `student_mark.php` | Student checks in with checkboxes |
| `index.php` (Back) | Returns to home page |

**Effect on interface:** Three blue buttons + gray Back button inside the container.

---

### `lecturer.php` — Lecturer Menu

**Purpose:** Hub for all lecturer actions.

| Code | What it does |
|------|--------------|
| `add_student.php` | Lecturer manually adds a student |
| `mark_attendance.php` | Live check-in monitoring + Save |
| `attendance.php?role=lecturer` | View records with Delete column |
| `index.php` (Back) | Returns to home page |

---

### `config/db.php` — Database Connection

**Purpose:** Connects PHP to MySQL. Included by every PHP page that needs the database.

```php
$host = "localhost";      // MySQL server address
$user = "root";             // MySQL username
$password = "...";          // MySQL password
$db = "attendance_db";      // Database name

$conn = mysqli_connect($host, $user, $password, $db);
```

| Code | What it does |
|------|--------------|
| `mysqli_connect(...)` | Opens connection, stores it in `$conn` |
| `if (!$conn) { die(...) }` | Stops the page with an error if connection fails |

**Used by:** Every `.php` file that has `include "config/db.php"`.

---

### `register.php` — Student Self-Registration

**Purpose:** A student adds their own name and registration number.

#### PHP Logic (top of file, runs before HTML)

```php
include "config/db.php";
```
→ Loads database connection.

```php
if(isset($_POST['save'])){
```
→ Checks if the form was submitted (Save button pressed).

```php
$name = $_POST['name'];
$reg = $_POST['reg'];
```
→ Reads name and registration number from the form.

```php
mysqli_query($conn,"INSERT INTO students(name,reg_no) VALUES('$name','$reg')");
```
→ Inserts new student into `students` table.

```php
header("Location:student.php");
```
→ Redirects back to student menu after saving.

#### HTML Part

| Code | What it does |
|------|--------------|
| `<form method="POST">` | Sends data to the same page when submitted |
| `<input name="name" required>` | Name field (required) |
| `<input name="reg" required>` | Registration field (required) |
| `<button name="save">` | Triggers the PHP `if(isset($_POST['save']))` block |

---

### `add_student.php` — Lecturer Adds Student

**Purpose:** Same as `register.php`, but for the lecturer.

**Only difference:**
- Back link goes to `lecturer.php`
- After save, redirects to `lecturer.php`

Same INSERT query into `students` table.

---

### `student_mark.php` — Student Check-In (Most Important Student Page)

**Purpose:** Students tick a checkbox to mark Present. No Save button — instant submit.

#### PHP Logic

```php
$date = date("Y-m-d");
```
→ Gets today's date (e.g. `2026-07-09`). Used to avoid duplicate check-ins on the same day.

```php
if(isset($_POST['check'])){
```
→ Runs when a checkbox form is submitted.

```php
$check = mysqli_query($conn,"SELECT id, status FROM attendance
WHERE student_id='$id' AND attendance_date='$date'");
```
→ Checks if this student already has a record today.

**If record exists and status is NOT Present:**
```php
mysqli_query($conn,"UPDATE attendance SET status='Present' WHERE id='...'");
```
→ Updates to Present (e.g. was Absent from a previous Save).

**If no record exists:**
```php
mysqli_query($conn,"INSERT INTO attendance(...) VALUES('$id','Present','$date')");
```
→ Creates new Present record for today.

```php
header("Location:student_mark.php");
exit;
```
→ Reloads the same page so checkbox shows as checked and disabled.

#### HTML / Display Logic

```php
$result = mysqli_query($conn,"SELECT * FROM students");
while($row=mysqli_fetch_assoc($result))
```
→ Fetches all students and loops through them to build table rows.

```php
$checked = mysqli_query($conn,"SELECT id FROM attendance
WHERE student_id='...' AND attendance_date='$date' AND status='Present'");
$is_checked = mysqli_num_rows($checked) > 0;
```
→ Checks if this student is already Present today.

| Checkbox state | Meaning |
|----------------|---------|
| Unchecked, clickable | Not yet checked in — `onchange="this.form.submit()"` auto-submits |
| Checked, disabled | Already checked in today — cannot duplicate |

```html
<form method="POST">
<input type="hidden" name="check" value="<?php echo $row['id']; ?>">
```
→ Hidden field sends the student ID when checkbox is ticked.

**Effect on interface:** Table of all students with a checkbox column. Ticking = instant save.

**Effect on lecturer side:** After Refresh on `mark_attendance.php`, this student appears in the list.

---

### `mark_attendance.php` — Lecturer Live Monitor + Finalize

**Purpose:** Lecturer watches students check in, can delete mistakes, then Save to finalize.

#### Part 1 — Save Logic (PHP top)

```php
if(isset($_POST['save'])){
```
→ Runs when lecturer clicks **Save**.

```php
$students = mysqli_query($conn,"SELECT * FROM students");
while($row=mysqli_fetch_assoc($students)){
```
→ Loops through **every** student.

```php
$check = mysqli_query($conn,"SELECT id FROM attendance
WHERE student_id='$id' AND attendance_date='$date'");
if(mysqli_num_rows($check) == 0){
mysqli_query($conn,"INSERT INTO attendance(...) VALUES('$id','Absent','$date')");
}
```
→ If a student has **no record today**, mark them **Absent**.
→ Students who already checked in (Present) are left unchanged.

```php
header("Location:attendance.php?role=lecturer");
```
→ Goes to View Attendance after finalizing.

#### Part 2 — Live Check-In List (HTML)

```php
$sql="SELECT attendance.id, students.name, students.reg_no
FROM attendance
JOIN students ON attendance.student_id=students.id
WHERE attendance.status='Present'
AND attendance.attendance_date='$date'";
```
→ Shows only students marked **Present today**.

| Column | Source |
|--------|--------|
| Name | `students.name` |
| Registration | `students.reg_no` |
| Delete | Link to `delete.php?id=...&from=mark` |

```html
<button type="button" class="refresh" onclick="location.href='mark_attendance.php'">Refresh</button>
```
→ Reloads page to fetch newly checked-in students (no websocket — manual refresh).

```html
<button name="save">Save</button>
```
→ Finalizes attendance (marks missing students as Absent).

---

### `attendance.php` — View Attendance Records

**Purpose:** Shows all Present students. Different view for Student vs Lecturer.

```php
$role = isset($_GET['role']) ? $_GET['role'] : 'lecturer';
```
→ Reads `?role=student` or `?role=lecturer` from the URL.
→ Controls whether Delete column appears.

```php
WHERE attendance.status='Present'
```
→ Only shows Present students (Absent never shown here).

```php
<?php if($role == 'lecturer'){ ?>
<th>Delete</th>
<?php } ?>
```
→ Delete column **only for lecturer**.

| Role | Delete button | Back goes to |
|------|---------------|--------------|
| Student | Hidden | `student.php` |
| Lecturer | Shown | `lecturer.php` |

---

### `delete.php` — Remove One Attendance Record

**Purpose:** Deletes a single row from `attendance` table. No HTML — only PHP.

```php
$id = $_GET['id'];
```
→ Gets attendance record ID from URL.

```php
mysqli_query($conn,"DELETE FROM attendance WHERE id='$id'");
```
→ Removes that record from database.

```php
$from = isset($_GET['from']) ? $_GET['from'] : '';
if($from == 'mark'){
    header("Location:mark_attendance.php");
}else{
    header("Location:attendance.php?role=lecturer");
}
```
→ Sends user back to the correct page:
- From lecturer Mark Attendance → back to `mark_attendance.php`
- From View Attendance → back to `attendance.php?role=lecturer`

**Used when:** Lecturer clicks Delete on live list or view page. Confirmation popup comes from `confirmDelete()` in JavaScript.

---

## 7. JavaScript — `script.js`

Loaded on **every page** at the bottom before `</body>`.

---

### Background Slideshow

```javascript
var images = [
  "Kampala-International-University-in-Tanzania-KIUT.jpeg",
  "Health_Science_&_Allied_Science_Building.jpg"
];
```
→ List of background image file names in the project folder.

```javascript
var slide1 = document.createElement("div");
slide1.className = "bg-slide";
```
→ Creates invisible full-screen `div` elements for crossfade effect.

```javascript
slide1.style.backgroundImage = "url('" + images[0] + "')";
slide1.style.opacity = 1;
slide2.style.opacity = 0;
```
→ First image visible, second hidden.

```javascript
setInterval(function(){ ... }, 5000);
```
→ Every **5 seconds**, swaps to next image.

```javascript
next.style.opacity = 1;
current.style.opacity = 0;
```
→ Fades new image in, old image out (smooth crossfade via CSS `transition`).

**Effect on interface:** Campus photos rotate gently behind all pages. Not part of attendance logic.

---

### `confirmDelete()` Function

```javascript
function confirmDelete(){
    return confirm("Delete this record?");
}
```

| Part | Meaning |
|------|---------|
| `confirm(...)` | Browser popup: OK or Cancel |
| `return true` (OK) | Link continues → `delete.php` runs |
| `return false` (Cancel) | Link cancelled → nothing deleted |

**Used in HTML as:**
```html
<a href="delete.php?id=5" onclick="return confirmDelete();">Delete</a>
```

**Effect:** Prevents accidental deletion.

---

## 8. CSS — `css/style.css`

All pages share one stylesheet.

---

### Font

```css
@import url('https://fonts.googleapis.com/css2?family=Poppins...');
body { font-family: 'Poppins', Arial, sans-serif; }
```
→ Loads **Poppins** from Google. Clean, modern, readable.

---

### Background Layers

| Rule | Effect |
|------|--------|
| `body { background-color: #333 }` | Dark fallback behind images |
| `.bg-slide` | Full-screen image layer (created by JavaScript) |
| `.bg-slide { transition: opacity 2.5s ease-in-out }` | Smooth fade between images |
| `body::before { background: rgba(0,0,0,0.65) }` | Dark shade overlay on photos (makes text readable) |

**Layer order (back to front):**
1. Background image (`.bg-slide`)
2. Dark shade (`body::before`)
3. White container (`.container`)

---

### Container (White Box)

```css
.container {
  max-width: 680px;
  margin-top: 18vh;
  margin-left: 50%;
  transform: translateX(-42%);
  background: rgba(255,255,255,0.88);
  box-shadow: 0 4px 20px rgba(0,0,0,0.35);
}
```

| Property | Effect |
|----------|--------|
| `max-width: 680px` | Box width limit |
| `margin-top: 18vh` | Sits below top of screen (not stuck at top) |
| `translateX(-42%)` | Slightly off-center (not perfectly centered) |
| `rgba(255,255,255,0.88)` | Slightly transparent white |
| `box-shadow` | Shadow around box for depth |

---

### Buttons and Links

| Class | Color | Used for |
|-------|-------|----------|
| `a` (default) | Blue `#007BFF` | Main navigation links |
| `.back` | Gray `#6c757d` | Back buttons |
| `.refresh` / `button.refresh` | Green `#28a745` | Refresh button |
| `button` (default) | Green | Save buttons |
| `a:hover` | Darker blue | Hover effect on links |

---

### Table

```css
th { background: #007BFF; color: white; }
th, td { padding: 10px; border: 1px solid #ddd; }
```
→ Blue header row, bordered cells. Used on all attendance tables.

---

### Form Inputs

```css
input, select { width: 80%; max-width: 300px; ... }
input[type="checkbox"] { width: auto; }
```
→ Text inputs are wide; checkboxes stay small (normal size).

---

## 9. PHP Functions Used (Quick Reference)

| PHP Function | Where used | What it does |
|--------------|------------|--------------|
| `include "config/db.php"` | Most PHP files | Brings in `$conn` database connection |
| `isset($_POST['save'])` | Forms with Save button | Detects form submission |
| `isset($_POST['check'])` | `student_mark.php` | Detects checkbox submission |
| `isset($_GET['role'])` | `attendance.php` | Reads student/lecturer mode from URL |
| `isset($_GET['from'])` | `delete.php` | Knows which page to return to |
| `$_POST['name']` | register, add_student | Gets form field values |
| `$_GET['id']` | delete.php | Gets record ID from URL |
| `date("Y-m-d")` | mark pages | Today's date for attendance |
| `mysqli_connect()` | db.php | Connect to MySQL |
| `mysqli_query()` | All PHP logic files | Run SQL (SELECT, INSERT, UPDATE, DELETE) |
| `mysqli_fetch_assoc()` | All loops | Get one row as array |
| `mysqli_num_rows()` | Check queries | Count how many rows returned |
| `header("Location:...")` | After save/delete | Redirect to another page |
| `exit` | student_mark.php | Stop PHP after redirect |
| `echo` | HTML sections | Print data into the page |

---

## 10. SQL Queries Used (Quick Reference)

| Query | File | Purpose |
|-------|------|---------|
| `INSERT INTO students` | register.php, add_student.php | Add new student |
| `SELECT * FROM students` | student_mark, mark_attendance | List all students |
| `INSERT INTO attendance ... Present` | student_mark.php | Student checks in |
| `UPDATE attendance SET status='Present'` | student_mark.php | Change Absent to Present |
| `SELECT ... JOIN students ... Present` | mark_attendance, attendance | Show present students with names |
| `INSERT INTO attendance ... Absent` | mark_attendance.php (Save) | Mark unchecked students absent |
| `DELETE FROM attendance WHERE id=` | delete.php | Remove one record |

---

## 11. Who Does What — Group Guide

| Task | Who | Page |
|------|-----|------|
| Set up database | Developer / DBA | `attendance.sql`, `config/db.php` |
| Design / styling | Frontend person | `css/style.css`, images, `script.js` |
| Student check-in logic | Backend person | `student_mark.php` |
| Lecturer monitor logic | Backend person | `mark_attendance.php` |
| View records | Both roles | `attendance.php` |
| Testing full flow | Whole group | Start at `index.php` |

---

## 12. Testing Checklist (Start → Finish)

### Student path
- [ ] Open `index.php` → click Student
- [ ] Register a new student (name + reg number)
- [ ] Mark Attendance → tick checkbox → page reloads, checkbox locked
- [ ] View Attendance → student appears as Present
- [ ] Back button returns correctly

### Lecturer path
- [ ] Open `index.php` → click Lecturer
- [ ] Add Student (optional)
- [ ] Mark Attendance → click Refresh → checked-in students appear
- [ ] Delete a wrong entry → student disappears from list
- [ ] Click Save → redirects to View Attendance
- [ ] Unchecked students are Absent (not shown in view — only Present shown)
- [ ] Delete from View Attendance works

### Interface
- [ ] Background images fade every 5 seconds
- [ ] Container is slightly off-center with transparency
- [ ] Poppins font loads
- [ ] Delete shows confirmation popup

---

## 13. Common Issues

| Problem | Cause | Fix |
|---------|-------|-----|
| Blank / 500 error | File permissions | `chmod 644 *.php` and `chmod 755` folders |
| Database error | Wrong password in db.php | Edit `config/db.php` |
| Student not appearing on lecturer page | Lecturer didn't click Refresh | Click Refresh on Mark Attendance |
| Checkbox doesn't save | Database connection failed | Check `config/db.php` and MySQL running |
| Background images missing | Image files not in folder | Keep `.jpeg` and `.jpg` in `/Attendance/` |

---

## 14. Summary — The Whole Logic in One Paragraph

Students register themselves (or lecturer adds them) into the `students` table. During class, students open **Mark Attendance** and tick a checkbox — this instantly inserts a **Present** record for today into the `attendance` table. The lecturer opens **Mark Attendance**, clicks **Refresh**, and sees those students appear. The lecturer can **Delete** wrong entries. When class ends, the lecturer clicks **Save**, which marks all students who never checked in as **Absent**. **View Attendance** shows only **Present** students — students see it read-only; lecturers can also delete records there. The interface uses `style.css` for layout and design, and `script.js` for the background slideshow and delete confirmation.

---

*Document version: July 2026 — Student Attendance System, KIUT*
