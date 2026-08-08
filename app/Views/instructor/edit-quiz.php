<?php

use App\Core\Session;

$course = $course ?? [];
$lesson = $lesson ?? [];
$questions = $questions ?? [];
$initialQuestions = json_encode($questions, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <a class="text-decoration-none small" href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($course['id'] ?? 0) ?>">
            <i class="bi bi-arrow-left me-1"></i> Back to curriculum
        </a>
        <h2 class="mt-2 mb-1">Edit Quiz</h2>
        <p class="text-muted mb-0"><?= htmlspecialchars($course['title'] ?? '') ?> · <?= htmlspecialchars($lesson['title'] ?? 'Quiz') ?></p>
    </div>
    <button type="button" id="addQuestionTop" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Question
    </button>
</div>

<form id="quizEditorForm" method="POST" action="<?= BASE_URL ?>/instructor/curriculum/quiz/update">
    <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">
    <input type="hidden" name="lesson_id" value="<?= (int)($lesson['id'] ?? 0) ?>">
    <input type="hidden" name="questions_json" id="questionsJson">

    <div class="row g-4">
        <div class="col-xl-8">
            <div id="quizValidation" class="alert alert-danger d-none" role="alert"></div>
            <div id="questionList"></div>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" id="addQuestionBottom" class="btn btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Another Question
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle me-1"></i> Save Quiz
                </button>
            </div>
        </div>

        <aside class="col-xl-4">
            <div class="ins-card sticky-top" style="top:20px;">
                <div class="ins-card-header">
                    <h5 class="ins-card-title mb-0"><i class="bi bi-sliders me-2"></i>Quiz Settings</h5>
                </div>
                <div class="ins-card-body">
                    <div class="mb-3">
                        <label class="ins-label" for="quizPassMark">Pass mark</label>
                        <div class="input-group">
                            <input id="quizPassMark" class="form-control" type="number" name="quiz_pass_mark" min="1" max="100" value="<?= (int)($lesson['quiz_pass_mark'] ?? 80) ?>" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="ins-label" for="quizMaxAttempts">Maximum attempts</label>
                        <input id="quizMaxAttempts" class="form-control" type="number" name="quiz_max_attempts" min="0" max="1000" value="<?= (int)($lesson['quiz_max_attempts'] ?? 0) ?>">
                        <small class="text-muted">Use 0 for unlimited attempts.</small>
                    </div>

                    <div class="mb-3">
                        <label class="ins-label" for="quizStatus">Status</label>
                        <select id="quizStatus" class="form-select" name="status">
                            <option value="published" <?= ($lesson['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= ($lesson['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="quiz_show_feedback" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="showFeedback" name="quiz_show_feedback" value="1" <?= (int)($lesson['quiz_show_feedback'] ?? 1) === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="showFeedback">Show answer feedback</label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="quiz_randomize" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="randomizeQuiz" name="quiz_randomize" value="1" <?= (int)($lesson['quiz_randomize'] ?? 0) === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="randomizeQuiz">Randomize question order</label>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input type="hidden" name="is_required" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="requiredQuiz" name="is_required" value="1" <?= (int)($lesson['is_required'] ?? 1) === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="requiredQuiz">Required for course completion</label>
                    </div>

                    <div class="alert alert-info small mb-0">
                        Scores are calculated on the server. A required quiz is completed only after the learner reaches the pass mark.
                    </div>
                </div>
            </div>
        </aside>
    </div>
</form>

<template id="questionTemplate">
    <article class="ins-card mb-3 quiz-question-card" data-question-index="">
        <div class="ins-card-header d-flex align-items-center justify-content-between gap-2">
            <h5 class="ins-card-title mb-0"><span class="question-number">Question 1</span></h5>
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-secondary move-up" title="Move up"><i class="bi bi-arrow-up"></i></button>
                <button type="button" class="btn btn-outline-secondary move-down" title="Move down"><i class="bi bi-arrow-down"></i></button>
                <button type="button" class="btn btn-outline-secondary duplicate-question" title="Duplicate"><i class="bi bi-copy"></i></button>
                <button type="button" class="btn btn-outline-danger remove-question" title="Remove"><i class="bi bi-trash"></i></button>
            </div>
        </div>
        <div class="ins-card-body">
            <div class="mb-3">
                <label class="ins-label">Question text</label>
                <textarea class="form-control question-text" rows="2" placeholder="Enter the question" required></textarea>
            </div>

            <div class="row g-3 options-grid"></div>

            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <label class="ins-label">Correct answer</label>
                    <select class="form-select correct-answer" required>
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="ins-label">Explanation</label>
                    <textarea class="form-control explanation" rows="2" placeholder="Explain why the answer is correct"></textarea>
                </div>
            </div>
        </div>
    </article>
</template>

<style>
.quiz-question-card { border:1px solid #e2e8f0; }
.quiz-question-card .ins-card-header { background:#f8fafc; }
.option-key { width:42px; font-weight:800; justify-content:center; }
[data-bs-theme="dark"] .quiz-question-card { border-color:#30363d; }
[data-bs-theme="dark"] .quiz-question-card .ins-card-header { background:#161b22; }
</style>

<script>
(() => {
    const initialQuestions = <?= $initialQuestions ?: '[]' ?>;
    const questionList = document.getElementById('questionList');
    const template = document.getElementById('questionTemplate');
    const form = document.getElementById('quizEditorForm');
    const jsonInput = document.getElementById('questionsJson');
    const validation = document.getElementById('quizValidation');
    const optionKeys = ['a', 'b', 'c', 'd'];

    function blankQuestion() {
        return {
            question: '',
            options: {a: '', b: '', c: '', d: ''},
            correct: 'a',
            explanation: ''
        };
    }

    function addQuestion(data = blankQuestion(), afterCard = null) {
        const fragment = template.content.cloneNode(true);
        const card = fragment.querySelector('.quiz-question-card');
        card.querySelector('.question-text').value = data.question || '';
        card.querySelector('.correct-answer').value = String(data.correct || 'a').toLowerCase();
        card.querySelector('.explanation').value = data.explanation || '';

        const optionsGrid = card.querySelector('.options-grid');
        optionKeys.forEach(key => {
            const column = document.createElement('div');
            column.className = 'col-md-6';
            column.innerHTML = `
                <label class="ins-label">Option ${key.toUpperCase()}</label>
                <div class="input-group">
                    <span class="input-group-text option-key">${key.toUpperCase()}</span>
                    <input type="text" class="form-control option-input" data-option-key="${key}" placeholder="Answer option ${key.toUpperCase()}" required>
                </div>`;
            column.querySelector('input').value = (data.options && data.options[key]) || '';
            optionsGrid.appendChild(column);
        });

        wireCard(card);
        if (afterCard && afterCard.parentNode === questionList) {
            afterCard.insertAdjacentElement('afterend', card);
        } else {
            questionList.appendChild(card);
        }
        refreshNumbers();
        return card;
    }

    function wireCard(card) {
        card.querySelector('.remove-question').addEventListener('click', () => {
            if (questionList.querySelectorAll('.quiz-question-card').length <= 1) {
                showError('A quiz must contain at least one question.');
                return;
            }
            card.remove();
            refreshNumbers();
        });

        card.querySelector('.duplicate-question').addEventListener('click', () => {
            addQuestion(readCard(card), card);
        });

        card.querySelector('.move-up').addEventListener('click', () => {
            const previous = card.previousElementSibling;
            if (previous) questionList.insertBefore(card, previous);
            refreshNumbers();
        });

        card.querySelector('.move-down').addEventListener('click', () => {
            const next = card.nextElementSibling;
            if (next) questionList.insertBefore(next, card);
            refreshNumbers();
        });
    }

    function readCard(card) {
        const options = {};
        card.querySelectorAll('.option-input').forEach(input => {
            options[input.dataset.optionKey] = input.value.trim();
        });
        return {
            question: card.querySelector('.question-text').value.trim(),
            options,
            correct: card.querySelector('.correct-answer').value,
            explanation: card.querySelector('.explanation').value.trim()
        };
    }

    function refreshNumbers() {
        questionList.querySelectorAll('.quiz-question-card').forEach((card, index) => {
            card.dataset.questionIndex = String(index);
            card.querySelector('.question-number').textContent = `Question ${index + 1}`;
            card.querySelector('.move-up').disabled = index === 0;
            card.querySelector('.move-down').disabled = index === questionList.children.length - 1;
        });
    }

    function showError(message) {
        validation.textContent = message;
        validation.classList.remove('d-none');
        validation.scrollIntoView({behavior: 'smooth', block: 'center'});
    }

    function clearError() {
        validation.textContent = '';
        validation.classList.add('d-none');
    }

    document.getElementById('addQuestionTop').addEventListener('click', () => addQuestion());
    document.getElementById('addQuestionBottom').addEventListener('click', () => addQuestion());

    form.addEventListener('submit', event => {
        clearError();
        const questions = Array.from(questionList.querySelectorAll('.quiz-question-card')).map(readCard);
        const invalidIndex = questions.findIndex(question => {
            const options = Object.values(question.options).filter(Boolean);
            return !question.question || options.length < 2 || !question.options[question.correct];
        });

        if (invalidIndex >= 0) {
            event.preventDefault();
            showError(`Question ${invalidIndex + 1} needs question text, at least two options, and a valid correct answer.`);
            return;
        }

        jsonInput.value = JSON.stringify(questions);
    });

    (initialQuestions.length ? initialQuestions : [blankQuestion()]).forEach(addQuestion);
})();
</script>
