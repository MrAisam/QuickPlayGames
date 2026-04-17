<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

// Add
if (isset($_POST['add'])) {
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct = $_POST['correct_answer'];
    $difficulty = $_POST['difficulty'];

    $sql = "INSERT INTO questions (question, option1, option2, option3, option4, correct_answer, difficulty)
            VALUES ('$question', '$option1', '$option2', '$option3', '$option4', '$correct', '$difficulty')";
    $conn->query($sql);
    header("Location: questions.php");
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM questions WHERE id=$id";
    $conn->query($sql);
    header("Location: questions.php");
    exit();
}

// Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct = $_POST['correct_answer'];
    $difficulty = $_POST['difficulty'];

    $sql = "UPDATE questions 
            SET question='$question', option1='$option1', option2='$option2', 
                option3='$option3', option4='$option4', correct_answer='$correct', difficulty='$difficulty' 
            WHERE id=$id";
    $conn->query($sql);
    header("Location: questions.php");
    exit();
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$whereClause = $filter !== 'all' ? "WHERE difficulty='$filter'" : "";

// Fetch questions
$result = $conn->query("SELECT * FROM questions $whereClause ORDER BY id DESC");
$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

// Get counts
$totalQuestions = $conn->query("SELECT COUNT(*) as count FROM questions")->fetch_assoc()['count'];
$easyCount = $conn->query("SELECT COUNT(*) as count FROM questions WHERE difficulty='easy'")->fetch_assoc()['count'];
$mediumCount = $conn->query("SELECT COUNT(*) as count FROM questions WHERE difficulty='medium'")->fetch_assoc()['count'];
$hardCount = $conn->query("SELECT COUNT(*) as count FROM questions WHERE difficulty='hard'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){var s=localStorage.getItem("qp_theme");if(s==="dark")document.documentElement.setAttribute("data-theme","dark");})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
        <header class="admin-header">
        <div class="admin-header-left">
            <div class="admin-logo-icon">🎮</div>
            <div class="admin-logo">QuickPlay <span>Admin Panel</span></div>
        </div>
        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="users.php">Users</a>
            <a href="questions.php" class="active">Questions</a>
            <a href="sessions.php">Sessions</a>
            <a href="feedback.php">Feedback</a>
            <a href="analytics.php">Analytics</a>
            <a href="../pages/index.php">← Site</a>
        </nav>
        <div class="admin-user">
            <div class="admin-user-badge">
                <div class="admin-user-avatar">👤</div>
                <span class="admin-user-name"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
            </div>
            <button class="admin-theme-btn" id="adminThemeBtn" title="Toggle theme">🌙</button>
            <a href="../auth/logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="admin-container">
        <h2>Manage Quiz Questions</h2>

        <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
            <div class="stat-card">
                <div class="stat-icon">❓</div>
                <div class="stat-info">
                    <h3><?php echo $totalQuestions; ?></h3>
                    <p>Total Questions</p>
                </div>
            </div>
            <div class="stat-card" style="background: #d4edda;">
                <div class="stat-icon">😊</div>
                <div class="stat-info">
                    <h3><?php echo $easyCount; ?></h3>
                    <p>Easy</p>
                </div>
            </div>
            <div class="stat-card" style="background: #fff3cd;">
                <div class="stat-icon">🤔</div>
                <div class="stat-info">
                    <h3><?php echo $mediumCount; ?></h3>
                    <p>Medium</p>
                </div>
            </div>
            <div class="stat-card" style="background: #f8d7da;">
                <div class="stat-icon">😰</div>
                <div class="stat-info">
                    <h3><?php echo $hardCount; ?></h3>
                    <p>Hard</p>
                </div>
            </div>
        </div>

        <div class="filter-tabs">
            <a href="questions.php?filter=all" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">All Questions</a>
            <a href="questions.php?filter=easy" class="filter-tab <?php echo $filter === 'easy' ? 'active' : ''; ?>">Easy</a>
            <a href="questions.php?filter=medium" class="filter-tab <?php echo $filter === 'medium' ? 'active' : ''; ?>">Medium</a>
            <a href="questions.php?filter=hard" class="filter-tab <?php echo $filter === 'hard' ? 'active' : ''; ?>">Hard</a>
        </div>

        <div class="form-box">
            <h3 id="form-title">Add New Question</h3>
            <form id="question-form" method="POST" action="questions.php">
                <input type="hidden" name="id" id="id">
                
                <label>Question</label>
                <textarea name="question" id="question" rows="3" placeholder="Enter your question" required></textarea>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>Option 1</label>
                        <input type="text" name="option1" id="option1" placeholder="Option 1" required>
                    </div>
                    <div>
                        <label>Option 2</label>
                        <input type="text" name="option2" id="option2" placeholder="Option 2" required>
                    </div>
                    <div>
                        <label>Option 3</label>
                        <input type="text" name="option3" id="option3" placeholder="Option 3" required>
                    </div>
                    <div>
                        <label>Option 4</label>
                        <input type="text" name="option4" id="option4" placeholder="Option 4" required>
                    </div>
                </div>

                <label>Correct Answer</label>
                <input type="text" name="correct_answer" id="correct_answer" placeholder="Enter correct answer exactly as above" required>
                
                <label>Difficulty Level</label>
                <select name="difficulty" id="difficulty" required>
                    <option value="easy">Easy</option>
                    <option value="medium" selected>Medium</option>
                    <option value="hard">Hard</option>
                </select>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" id="submit-btn" name="add">Add Question</button>
                    <button type="button" onclick="resetForm()" style="background: #6c757d;">Cancel</button>
                </div>
            </form>
        </div>

        <h3>Existing Questions (<?php echo count($questions); ?>)</h3>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Options</th>
                        <th>Correct</th>
                        <th>Difficulty</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="questions-body">
                    <?php foreach ($questions as $q): ?>
                    <tr>
                        <td><?php echo $q['id']; ?></td>
                        <td style="text-align: left;"><?php echo htmlspecialchars($q['question']); ?></td>
                        <td style="text-align: left; font-size: 0.85rem;">
                            1. <?php echo htmlspecialchars($q['option1']); ?><br>
                            2. <?php echo htmlspecialchars($q['option2']); ?><br>
                            3. <?php echo htmlspecialchars($q['option3']); ?><br>
                            4. <?php echo htmlspecialchars($q['option4']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($q['correct_answer']); ?></td>
                        <td>
                            <span class="difficulty-badge <?php echo $q['difficulty']; ?>">
                                <?php echo ucfirst($q['difficulty']); ?>
                            </span>
                        </td>
                        <td>
                            <button onclick='editQuestion(<?php echo json_encode($q); ?>)' style="padding: 6px 12px; font-size: 0.9rem;">Edit</button>
                            <a href="questions.php?delete=<?php echo $q['id']; ?>" onclick="return confirm('Delete this question?')" class="delete-link" style="margin-left: 8px;">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        function editQuestion(q) {
            document.getElementById("form-title").innerText = "Edit Question";
            document.getElementById("id").value = q.id;
            document.getElementById("question").value = q.question;
            document.getElementById("option1").value = q.option1;
            document.getElementById("option2").value = q.option2;
            document.getElementById("option3").value = q.option3;
            document.getElementById("option4").value = q.option4;
            document.getElementById("correct_answer").value = q.correct_answer;
            document.getElementById("difficulty").value = q.difficulty;
            document.getElementById("submit-btn").name = "update";
            document.getElementById("submit-btn").innerText = "Update Question";
            window.scrollTo(0, 0);
        }

        function resetForm() {
            document.getElementById("form-title").innerText = "Add New Question";
            document.getElementById("question-form").reset();
            document.getElementById("submit-btn").name = "add";
            document.getElementById("submit-btn").innerText = "Add Question";
        }
    </script>
<script>
document.addEventListener("DOMContentLoaded",function(){
  var btn=document.getElementById("adminThemeBtn");
  if(!btn)return;
  function upd(){var d=document.documentElement.getAttribute("data-theme")==="dark";btn.textContent=d?"☀️":"🌙";}
  upd();
  btn.addEventListener("click",function(){
    var d=document.documentElement.getAttribute("data-theme")==="dark";
    if(d){document.documentElement.removeAttribute("data-theme");localStorage.setItem("qp_theme","light");}
    else{document.documentElement.setAttribute("data-theme","dark");localStorage.setItem("qp_theme","dark");}
    upd();
  });
  var cards=document.querySelectorAll(".stat-card,.admin-card,.feedback-item,.table-container,.metric-card");
  var obs=new IntersectionObserver(function(entries){
    entries.forEach(function(e,i){
      if(e.isIntersecting){
        setTimeout(function(){e.target.classList.add("animate__animated","animate__fadeInUp");},i*80);
        obs.unobserve(e.target);
      }
    });
  },{threshold:0.1});
  cards.forEach(function(c){obs.observe(c);});
});
</script>
</body>
</html>