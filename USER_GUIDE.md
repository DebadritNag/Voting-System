# Election Management Dashboard - User Guide

## 👨‍💼 For Administrators

### Accessing Admin Dashboard

**Step 1: Login**
- Go to your Voter's Club login page
- Enter your admin credentials
- Ensure your role is set to "admin"

**Step 2: Navigate to Features**
- Look at the left sidebar
- You'll see "Analytics" and "Voting Results" options

---

### 📊 Analytics Dashboard

**URL**: `http://your-domain/admin/analytics`

**What You'll See**:
1. **Overview Cards** (Top Section)
   - Total Voters: All registered voters
   - Votes Cast: All submitted votes
   - Turnout %: Participation rate
   - Reported Issues: Problems reported by voters

2. **Three Main Charts**
   - Voter Turnout Line Chart (showing last 7 elections)
   - Top Candidates Bar Chart (showing vote counts)
   - Problem Categories Doughnut Chart (issue distribution)

3. **Problem Status Breakdown**
   - Pending: New issues not yet reviewed
   - Reviewed: Issues being handled
   - Resolved: Fixed issues

**How to Use**:
- Scroll to view all charts
- Hover over chart elements for details
- Click "CSV" to download data as spreadsheet
- Click "PDF" to download formatted report
- Last updated timestamp shows when data was refreshed

**Export Options**:
```
CSV Format: Spreadsheet-compatible (.csv file)
PDF Format: Text-based report (.txt)
```

---

### 🗳️ Voting Results Dashboard

**URL**: `http://your-domain/admin/results`

**Feature Overview**:
1. **Election Grid** (Main View)
   - Card for each election
   - Shows election title and description
   - Displays dates and candidate count
   - Shows total votes cast
   - Live badge for active elections

2. **Results Modal** (Click "View Results")
   - **Live Update Badge**: Shows if election is currently active
   - **Refresh Button**: Get latest results manually
   - **Export Buttons**: Download as CSV or PDF

3. **Winner Section**
   - 🏆 Large winner announcement
   - Candidate name and party
   - Total votes and percentage
   - Visual cards showing metrics

4. **Charts** (Dual visualization)
   - Bar Chart: Shows votes per candidate
   - Pie Chart: Shows vote percentage share

5. **Results Table**
   - Ranked list of all candidates
   - Medal emojis (🥇 🥈 🥉) for top 3
   - Candidate name and party
   - Vote count and percentage
   - Hover to highlight row

**How to Use**:
1. View all elections in grid format
2. Click "View Results" on any election
3. Modal opens with detailed information
4. Charts auto-refresh every 5 seconds if election is active
5. Click "Refresh Data" anytime to update manually
6. Export results using CSV or PDF buttons
7. Close modal when done

**Live Updates**:
- Auto-refresh: Every 5 seconds (while modal open)
- Shown with "🔄 Auto-updating..." badge
- Automatically stops when modal closes

---

### 👁️ View Problems Section

**URL**: `http://your-domain/admin/reports`

**Features**:
- Table of all problems reported by voters
- Search by problem text
- Filter by status (Pending, Reviewed, Resolved)
- Filter by category
- Click on problem to see details
- Update status with dropdown
- Delete resolved problems

---

## 👨‍🗳️ For Voters

### Accessing Voter Dashboard

**Step 1: Login**
- Go to your Voter's Club login page
- Enter your voter credentials
- Ensure your role is set to "voter"

**Step 2: Navigate to Features**
- Look at the left sidebar
- You'll see "Check Results" and "Vote History" options

---

### 📋 Check Results Page

**URL**: `http://your-domain/check-results`

**What You'll See**:
1. **Election Cards** (Grid Layout)
   - Each election shows:
     - Election name
     - Status (Active/Closed/Upcoming)
     - Description

2. **For Closed Elections**:
   - "Results Declared" message
   - **Winner Summary Card** showing:
     - 🏆 Winner name
     - Party affiliation
     - Total votes received
     - Vote percentage

3. **For Active Elections**:
   - "Voting in Progress" message
   - Note: Results available after voting ends

4. **For Upcoming Elections**:
   - Shows when voting will start

**How to Use**:

**Viewing Simple Results**:
- Scroll through all elections
- Closed elections show winner information
- Active elections show status

**Viewing Detailed Results**:
1. Click "View Detailed Results" on any closed election
2. Modal window opens showing:
   - Larger winner announcement
   - **Winner Info Cards**:
     - Total votes
     - Vote percentage
   - **Votes per Candidate Bar Chart**
   - **Vote Distribution Pie Chart**
   - **Full Results Table** with rankings:
     - 🥇 1st place
     - 🥈 2nd place
     - 🥉 3rd place
     - Other candidates ranked

**Download Results**:
1. Open detailed results modal
2. Click "Download PDF" button
3. File saves to your computer
4. Contains full results and rankings

---

### 📈 Vote History Page

**URL**: `http://your-domain/vote-history`

**Statistics at Top**:
- **Total Votes**: How many times you've voted
- **Elections Voted**: In how many elections you participated
- **Last Vote**: When you voted most recently

**Vote History Table** showing:
| Column | Information |
|--------|------------|
| Election | Name of the election |
| Candidate Voted | Who you voted for |
| Party | Candidate's party |
| Voted Date | When you voted |
| Status | If election is ongoing/complete |
| Result | If vote was counted |

**How to Use**:

**Search**:
1. Type in "Search elections..." box
2. Searches by:
   - Election name
   - Candidate name
   - Party name
3. Results update as you type

**Filter by Status**:
1. Click status dropdown
2. Select: Active, Closed, or Upcoming
3. Table shows only selected status
4. Leave blank to see all

**Sort by Date**:
1. Click "Sort" button
2. Toggles between:
   - Newest first (↓)
   - Oldest first (↑)
3. Table reorders automatically

**Combined Filtering**:
- Search AND filter work together
- Example: Search for "Mayor" AND show only "Closed" elections
- Table updates in real-time

**Empty State**:
- If you haven't voted yet, you'll see:
  - Empty inbox icon
  - "No Votes Found" message
  - Text: "You haven't voted in any elections yet"

---

## 🎨 Theme & Settings

### Dark Mode

**How to Enable**:
1. Look at sidebar bottom section
2. Find moon icon (🌙) labeled "Theme"
3. Click the toggle button
4. Screen switches between light and dark

**What Changes**:
- Dark mode: Dark gray backgrounds
- Light mode: White backgrounds
- Text colors adjust automatically
- Charts update to match theme

### Language Selection

**How to Change**:
1. Look at sidebar bottom
2. Find language dropdown
3. Select from available languages:
   - 🇬🇧 English
   - 🇮🇳 हिन्दी
   - 🇧🇩 বাংলা
4. Page refreshes with new language

---

## 📱 Mobile Usage

### What Works on Mobile

**Responsive Features**:
- Cards stack vertically
- Full-width buttons
- Touch-friendly navigation
- Swipeable sections
- Readable text sizes

**Charts on Mobile**:
- Smaller size but fully functional
- Tap to interact
- Readable legend
- All data visible

**Tables on Mobile**:
- Horizontal scroll for wide tables
- Pinch-to-zoom for better reading
- Sortable columns
- Responsive column width

### Tips for Mobile

1. **Landscape Mode**
   - Rotate phone for wider view
   - Better for charts and tables
   - More comfortable viewing

2. **Touch Gestures**
   - Tap buttons to click
   - Swipe to scroll
   - Pinch to zoom (if needed)

3. **Mobile Safari/Chrome**
   - Works in any modern browser
   - No app needed
   - Offline capability coming soon

---

## ❓ Frequently Asked Questions

### For Admins

**Q: How often do the analytics update?**
A: They update when you load the page. Click the blue "Refresh Data" button or reload the page for latest data.

**Q: Can I export just one election's results?**
A: Yes! Open an election's results and click the CSV or PDF button. Only that election's data exports.

**Q: What does "Live" badge mean?**
A: The election is currently active - voting is happening now. Results auto-update every 5 seconds.

**Q: Can I export to Excel?**
A: The CSV file opens in Excel. It's a spreadsheet-compatible format.

**Q: How long do auto-updates continue?**
A: Only while the results modal is open. Closing it stops auto-updates.

---

### For Voters

**Q: When can I see election results?**
A: After the election ends. The admin marks it as closed, then results appear in "Check Results."

**Q: Can I download my vote history?**
A: Yes, use the PDF download in detailed results. Your vote history shows on the page.

**Q: What does "Vote Counted" status mean?**
A: Your vote was successfully recorded in the closed election.

**Q: Can I change my vote?**
A: No, once submitted, votes cannot be changed. This protects election integrity.

**Q: Where do I find my voting records?**
A: Click "Vote History" in the sidebar. Shows all your past votes.

---

## 🔒 Privacy & Security

### Your Data is Protected

**Admin Data Security**:
- Only admins can see analytics
- Exports are timestamped
- Problem reports are encrypted
- Access logs maintained

**Voter Data Privacy**:
- Your votes are secret
- Only you see your vote history
- Results show votes per candidate, not per voter
- No personal vote information exposed

**General Security**:
- All data transferred over HTTPS
- Passwords encrypted in database
- Sessions expire after inactivity
- CSRF protection enabled

---

## 🎓 Tips & Tricks

### Admin Tips

1. **Monitor Live Elections**
   - Open results modal during voting
   - Watch vote counts increase
   - See trending changes

2. **Export Before Archiving**
   - Export results as records
   - Save to your computer
   - Multiple formats available

3. **Problem Tracking**
   - Mark issues as reviewed
   - Track resolution progress
   - Reference by category

4. **Analytics Trends**
   - Compare turnout across elections
   - Identify problem areas
   - Plan improvements

### Voter Tips

1. **Check Vote Status**
   - Use Vote History to confirm votes
   - See all participated elections
   - Track voting pattern

2. **Download Records**
   - Save result PDFs
   - Keep personal records
   - Proof of participation

3. **Search Efficiently**
   - Use specific keywords
   - Filter by status
   - Sort by date

4. **Mobile Access**
   - View on phone anytime
   - Use landscape for charts
   - Share results screenshots

---

## 📞 Support

### Having Issues?

**Dashboard Not Loading**:
1. Refresh the page (F5)
2. Clear browser cache
3. Check internet connection
4. Try different browser

**Charts Not Showing**:
1. Refresh page
2. Check JavaScript is enabled
3. Try without dark mode
4. Clear browser data

**Data Not Updating**:
1. Click "Refresh Data" button
2. Wait for API response
3. Check network connection
4. Check browser console for errors

**Export Not Working**:
1. Check pop-up blocker
2. Try different format (CSV vs PDF)
3. Check disk space
4. Try different browser

### Contact Support

For persistent issues:
1. Email: support@votersclub.local
2. Note the URL you're on
3. Describe what happened
4. Include error message if shown
5. Provide screenshots if helpful

---

## 🚀 Getting the Most Out of Your Dashboard

### Daily Admin Tasks

1. **Morning**: Check analytics for overnight activity
2. **During Elections**: Monitor live results
3. **End of Day**: Review reported problems
4. **Weekly**: Export reports for records

### For Voters

1. **Before Elections**: Check active elections
2. **After Voting**: Verify in vote history
3. **When Results Close**: Check outcomes
4. **Periodically**: Review voting pattern

---

## 🎉 You're All Set!

You now have a complete, professional Election Management Dashboard. 

**Next Steps**:
1. Log in with your credentials
2. Explore the relevant dashboard (Admin or Voter)
3. Try the features described above
4. Bookmark the URLs for quick access
5. Share with other users

**Remember**:
- Dark mode is available anytime
- All data is secure
- Charts update in real-time
- Export anytime for records
- Mobile-friendly design

---

**Dashboard Version**: 1.0.0
**Last Updated**: October 30, 2025
**Status**: ✅ Ready to Use

Happy voting! 🗳️
