<?php
require_once '../includes/db.php';

try {
    $conn->exec("ALTER TABLE skills ADD COLUMN IF NOT EXISTS video_url VARCHAR(255) NULL AFTER learning_content");

    // Clear existing for a clean high-industry reset
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $conn->exec("TRUNCATE TABLE questions;");
    $conn->exec("TRUNCATE TABLE user_progress;");
    $conn->exec("TRUNCATE TABLE skills;");
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // Skill Data with Videos and 5 Questions
    $skills = [
        [
            'tree_id' => 1,
            'name' => 'Kernel Memory Management',
            'desc' => 'Systems Architecture & Low Level Paging',
            'video' => 'https://www.youtube.com/embed/nBNpUoF7vMA', // Operating Systems Concepts
            'content' => '<h3>Deep Dive: Memory Paging</h3><p>Paging is a memory management scheme that eliminates the need for contiguous allocation of physical memory. This scheme permits the physical address space of a process to be non-contiguous.</p><ul><li><b>Pages</b>: Logical memory blocks.</li><li><b>Frames</b>: Physical memory blocks.</li><li><b>Page Table</b>: Map between pages and frames.</li></ul>',
            'questions' => [
                ['q' => 'What does MMU stand for?', 'opts' => ['Memory Management Unit', 'Main Memory Unit', 'Multi Memory Utility', 'Mapping Management Unit'], 'ans' => 'Memory Management Unit'],
                ['q' => 'Which component handles address translation?', 'opts' => ['ALU', 'MMU', 'Control Unit', 'Register'], 'ans' => 'MMU'],
                ['q' => 'Fragmentation within a page is called?', 'opts' => ['Internal Fragmentation', 'External Fragmentation', 'Segmented Fragmentation', 'Logical Fragmentation'], 'ans' => 'Internal Fragmentation'],
                ['q' => 'What is a TLB?', 'opts' => ['Translation Lookaside Buffer', 'Total Logical Base', 'Target Link Block', 'Transfer Load Byte'], 'ans' => 'Translation Lookaside Buffer'],
                ['q' => 'The size of a page is usually a power of?', 'opts' => ['2', '10', '8', '16'], 'ans' => '2']
            ]
        ],
        [
            'tree_id' => 2,
            'name' => 'React Virtual DOM',
            'desc' => 'Frontend Orchestration & Optimization',
            'video' => 'https://www.youtube.com/embed/7YhdqIR2Yzo', // Virtual DOM explained
            'content' => '<h3>Virtual DOM Mechanics</h3><p>The Virtual DOM is a programming concept where an ideal, or "virtual", representation of a UI is kept in memory and synced with the "real" DOM by a library such as ReactDOM. This process is called reconciliation.</p>',
            'questions' => [
                ['q' => 'What is the process of syncing Virtual DOM to Real DOM?', 'opts' => ['Reconciliation', 'Optimization', 'Hydration', 'Rendering'], 'ans' => 'Reconciliation'],
                ['q' => 'One benefit of Virtual DOM is?', 'opts' => ['Minimized DOM mutations', 'Direct hardware access', 'Faster CSS loading', 'Better SEO'], 'ans' => 'Minimized DOM mutations'],
                ['q' => 'Which algorithm React uses for Virtual DOM diffing?', 'opts' => ['Heuristic O(n)', 'Binary Search', 'Quick Sort', 'Greedy Algorithm'], 'ans' => 'Heuristic O(n)'],
                ['q' => 'What is "JSX"?', 'opts' => ['JavaScript XML', 'JSON Syntax X', 'Java Standard Extension', 'JavaScript Extra'], 'ans' => 'JavaScript XML'],
                ['q' => 'React re-renders a component when?', 'opts' => ['State or Props change', 'A variable is declared', 'CSS is updated', 'User scrolls'], 'ans' => 'State or Props change']
            ]
        ]
    ];

    $ins_skill = $conn->prepare("INSERT INTO skills (tree_id, name, description, learning_content, video_url) VALUES (?, ?, ?, ?, ?)");
    $ins_ques = $conn->prepare("INSERT INTO questions (skill_id, question, options, correct_answer) VALUES (?, ?, ?, ?)");

    foreach($skills as $s) {
        $ins_skill->execute([$s['tree_id'], $s['name'], $s['desc'], $s['content'], $s['video']]);
        $skill_id = $conn->lastInsertId();
        foreach($s['questions'] as $q) {
            $ins_ques->execute([$skill_id, $q['q'], json_encode($q['opts']), $q['ans']]);
        }
    }

    echo "Enhanced Dossier Populated: Video URLs, Deep Notes, and 5-Question Quizzes integrated.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
