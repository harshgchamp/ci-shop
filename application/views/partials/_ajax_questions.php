<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$counter = $offset;
foreach ($questions as $question) {
    $slug = clean_slug($question['slug']);
    $ques_slug = 'q/' . $slug . '/' . $question['id'];
?>
<article class="question single-question question-type-normal" data-question-id="<?= $question['id']; ?>">
    
    <h2 class="question-header">
        <div class="question-number"><?= ++$counter; ?></div>
        <div class="question-main"><?= $question['question']; ?></div>
    </h2>
    <div class="question-inner">
        <div class="form-style form-style-3">
            <div class="form-inputs clearfix question-options">
                <?php foreach ($question['options'] as $option) { ?>
                    <p>
                        <label class="color" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>">
                            <?= chr(64 + $option['id']); ?>. 
                        </label>
                        <input type="radio" name="poll-radio-<?= $question['id']; ?>" 
                            id="poll-<?= $question['id']; ?>-<?= $option['id']; ?>" 
                            value="<?= $option['is_correct'] ? 'correct' : 'incorrect'; ?>">
                        <label style="font-weight: 600;" for="poll-<?= $question['id']; ?>-<?= $option['id']; ?>">
                            <?= $option['text']; ?>
                        </label>
                    </p>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="question-bottom"> 
    <button class="btn btn-info explanation-btn" data-question-id="<?= $question['id']; ?>">Answer & Explanation</button>
    <button class="btn btn-info explanation-btn" onclick="window.location.href='<?php echo base_url($ques_slug); ?>'">Discuss in Board</button>
</div>

    <div class="row answer-container" id="explanation_<?= $question['id']; ?>" style="display:none;">
        <div class="col-md-12">
            <div>
                <h3 class="t_left">Answer & Solution</h3>
                <div><span class="color">Answer:</span><strong> Option <?= chr(64 + $question['answer']); ?></strong></div>
                <?php if ($question['explanation'] == ''): ?>
                    <div>No explanation. <a href="<?= base_url($ques_slug); ?>">Discuss</a></div>
                <?php else: ?>
                    <div><?= $question['explanation']; ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>
<div class="row">
    <div class="col-xs-12 alert-box" id="save_alert_<?= $question['id']; ?>" style="display:none;"></div>
</div>

<hr/>
<?php } ?>