# 🎯 REFERENCE CARD - AJ'S TODO LIST

## Quick Navigation

### 📌 WHERE TO START
**→ Read: [START_HERE.md](START_HERE.md)**

### ⚡ 5-Minute Setup
**→ Read: [QUICKSTART.md](QUICKSTART.md)**

### 📖 Full Documentation
**→ Read: [README-BACKEND.md](README-BACKEND.md)**

### 🎓 Project Overview
**→ Read: [PROJECT-SUMMARY.md](PROJECT-SUMMARY.md)**

### 📦 What's Included
**→ Read: [DELIVERABLES.md](DELIVERABLES.md)**

---

## 🚀 3-STEP DEPLOYMENT

```
1. Install XAMPP
   ↓
2. Copy files to htdocs/ajtodolist/
   ↓
3. Run setup.sh or setup.bat
   ↓
4. Open: http://localhost/ajtodolist/
```

---

## 📱 APP FEATURES

| Feature | How to Use |
|---------|-----------|
| **Add Task** | Click "+ Add Task" |
| **Move Task** | Drag to another column |
| **Edit Task** | Click pencil ✏️ icon |
| **Delete Task** | Click trash 🗑️ icon |
| **Search** | Type in search box |
| **Filter** | Auto-filters by search |
| **Dark Mode** | Click moon 🌙 icon |
| **Sync** | Click refresh 🔄 button |

---

## ⌨️ KEYBOARD SHORTCUTS

- **N** = New task
- **Escape** = Close modal

---

## 🔧 API ENDPOINTS

```javascript
GET  /api.php                    // Get all tasks
GET  /api.php?status=todo        // Get todo tasks
GET  /api.php?search=design      // Search tasks
POST /api.php                    // Create task
PUT  /api.php                    // Update task
DELETE /api.php                  // Delete task
```

---

## 📂 KEY FILES

| File | Purpose | Size |
|------|---------|------|
| `index.php` | Frontend app | 21KB |
| `api.php` | Backend API | 5.1KB |
| `config.php` | DB config | 2.1KB |
| `database.sql` | Schema | 1.3KB |
| `setup.sh` | Mac/Linux setup | <1KB |
| `setup.bat` | Windows setup | <1KB |

---

## 📊 DATABASE SCHEMA

```sql
CREATE TABLE tasks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255),
  status ENUM('todo','inprogress','completed','overdue'),
  date DATE,
  time TIME,
  tags JSON,
  assignee VARCHAR(50),
  description TEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

---

## 🎯 TASK STATUS VALUES

- `todo` = New task
- `inprogress` = Being worked on
- `completed` = Done
- `overdue` = Past due date

---

## 💾 SAMPLE TASK JSON

```json
{
  "title": "Design homepage",
  "status": "todo",
  "date": "2025-12-15",
  "time": "14:00",
  "tags": ["design", "urgent"],
  "assignee": "AJ",
  "description": "Create mockups"
}
```

---

## 🐛 QUICK FIXES

| Problem | Fix |
|---------|-----|
| MySQL not connecting | Start MySQL in XAMPP |
| 404 error | Check file location |
| Tasks not showing | F12 → check console |
| Database missing | Import database.sql |

---

## ✅ FEATURE CHECKLIST

- ✅ 4-Column Kanban board
- ✅ Drag & drop support
- ✅ CRUD operations
- ✅ Search & filter
- ✅ Mobile responsive
- ✅ Dark/light theme
- ✅ REST API
- ✅ MySQL database
- ✅ Auto database setup
- ✅ XAMPP compatible

---

## 🎯 DEPLOYMENT CHECKLIST

- [ ] Install XAMPP
- [ ] Copy files to htdocs
- [ ] Run setup.sh or setup.bat
- [ ] Start Apache & MySQL
- [ ] Open http://localhost/ajtodolist/
- [ ] Add a test task
- [ ] Test drag & drop
- [ ] Check dark mode
- [ ] Test on mobile (F12)

---

## 📍 FOLDER STRUCTURE

```
/workspaces/Schedulemaster-Aj/
├── Application Files
│   ├── index.php
│   ├── api.php
│   ├── config.php
│   └── database.sql
├── Setup Files
│   ├── setup.sh
│   └── setup.bat
├── Documentation
│   ├── START_HERE.md
│   ├── QUICKSTART.md
│   ├── README-BACKEND.md
│   ├── PROJECT-SUMMARY.md
│   ├── DELIVERABLES.md
│   ├── COMPLETION-CHECKLIST.md
│   └── FINAL-SUMMARY.md
└── Legacy
    ├── AjTodoList.html
    └── README.md
```

---

## 🎮 FEATURE MATRIX

| Feature | Desktop | Tablet | Mobile |
|---------|---------|--------|--------|
| Kanban Board | ✅ | ✅ | ✅ |
| Drag & Drop | ✅ | ✅ | ✅ |
| Search | ✅ | ✅ | ✅ |
| Edit/Delete | ✅ | ✅ | ✅ |
| Dark Mode | ✅ | ✅ | ✅ |

---

## 🌐 BROWSER SUPPORT

✅ Chrome/Edge (latest)
✅ Firefox (latest)
✅ Safari (latest)
✅ iOS Safari
✅ Android Chrome

---

## 💡 PRO TIPS

1. **Quick Create**: Press N to create task
2. **Quick Close**: Press Escape to close modal
3. **Search Tips**: Search works across title, description, tags
4. **Status Filter**: Click on column title to see full name
5. **Mobile**: Use F12 responsive mode for testing
6. **Sync**: Click 🔄 to refresh from database

---

## 🔐 SECURITY STATUS

- ✅ CORS headers configured
- ✅ JSON encoded data
- ⚠️ Add authentication for production
- ⚠️ Use HTTPS for production

---

## 🎓 LEARNING RESOURCES

- Frontend code: `index.php`
- Backend code: `api.php`
- Database: `database.sql`
- Docs: `README-BACKEND.md`

---

## 📞 QUICK CONTACTS

| Question | Answer | Location |
|----------|--------|----------|
| How to setup? | See QUICKSTART.md | [Link](QUICKSTART.md) |
| How to use API? | See README-BACKEND.md | [Link](README-BACKEND.md) |
| What's included? | See DELIVERABLES.md | [Link](DELIVERABLES.md) |
| Full overview? | See PROJECT-SUMMARY.md | [Link](PROJECT-SUMMARY.md) |

---

## 🚀 NEXT STEPS

1. Read [START_HERE.md](START_HERE.md)
2. Follow [QUICKSTART.md](QUICKSTART.md)
3. Deploy using setup script
4. Start using the app!

---

## ⏱️ TIME ESTIMATES

| Task | Time |
|------|------|
| Install XAMPP | 5-10 min |
| Deploy app | 2-3 min |
| Import database | 1 min |
| Start services | 1 min |
| **Total Setup** | **10-15 min** |

---

## 🎉 YOU'RE ALL SET!

Everything is ready. Just:

1. Get XAMPP
2. Run setup script
3. Start using!

---

**Still stuck?** → Read [START_HERE.md](START_HERE.md)
