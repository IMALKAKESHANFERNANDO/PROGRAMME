<?php
/* GPA TRACKE
 *PHP 7.4/PHP 8+
 *
 *marks boundaries:UOVT Mechatronics handbook reference.
 *Numeric grade points:provisinal assumptions.
 * Not verified for the student,s programme/batch.
 *
 *CA/exam minimums, repeat caps and concessions are not
 *automatically evaluted. Use an offical Gp override
 * where appropriate.

 */

$scale= [
        [85,"A+",4.00],
        [75,"A",4.00],
        [70,"A-",3.70],
        [65,"B+",3.30],
        [60,"B",3.00],
        [55,"C+",2.70],
        [50,"C",2.30],
        [45,"D+",2.00],
        [40,"D",1.70],
        [35,"E+",1.30],
        [30,"E",1.00],
        [0,"Blow 30",0.00]

];
function textvalue($value):string
{
    return is_string($value) ? trim($value) :"";
}
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
function numericValue (string $value): ?float
{
    if ($value == "" || !is_numeric($value)) {
        return null;
    }
    $number = (float)$value;
    return is_finite($number) ? $number : null;
}
function gradeFor(float $marks,array $scale):array
{

    foreach ($scale as [$minimum,$grade,$point]) {
        if($marks >=$minimum){
            return[
                    "grade"=>$grade,
                    "point"=>$point

            ];
        }
    }

    return[
            "grade"=>"_",
            "point"=>null
    ];

}
$ispost= $_SERVER["REQUEST_METHOD"] == "POST";

$selectedvalue = textvalue($_POST["semester"]?? "0");

$selected =ctype_digit($selectedvalue)
        ? max(0,min(7,(int)$selectedvalue))
        :0;
$postedRows= $_POST["rows"]?? [];

if(!is_array($postedRows)){
    $postedRows=[];

}
$data =[];
$summary=[];
$errors =[];
$allCredits =0.0;
$allWeights =0.0;

for($s=0; $s< 8;$s++) {
    $creditsTotal = 0.0;
    $pointsTotal = 0.0;
    $count = 0;


    $postedSemester = $postedRows[$s] ?? [];

    if (!is_array($postedSemester)) {
        $postedSemester = [];

    }

    $isPost=($_SERVER["REQUEST_METHOD"]?? "GET")=="POST";
    for ($r = 0; $r < 8; $r++) {
        $input = $spostedSemeester[$r] ?? [];

        if (!is_array($input)) {
            $input = [];

        }

        $row = [
                "name" => textvalue($input["name"] ?? ""),
                "credits" => textvalue($input["credits"] ?? ""),
                "marks" => textvalue($input["marks"] ?? ""),
                "override" => textvalue($input["override"] ?? ""),
                "exclude" => isset($input["exclude"])


        ];

        $data[$s][$r] = $row;


        if (!$isPost || $row["exclude"]) {
            continue;

        }

        // Blank result are not counted as Zero marks.
        if ($row["marks"] === "" && $row["override"] === "") {
            continue;
        }
    }

    $label = "semester" . ($s + 1)
            . ",subject" . ($s + 1);

    $credits = numericValue($row["credits"]);

    if ($credits === null || $credits < 0) {
        $errors[] = "$label: Credits must be greater than 0.";
        continue;

    }
    $marks = null;
    if ($row["marks"] !== ""){
        $marks =   numericValue($row["marks"]);

        if($marks === null || $marks <0 || $marks > 100) {
            $errors[]= "$label: Marks must be greater than 100.";
            continue;
        }
    }
    // official GP overrides the estimated mark-to-GP mapping.
    if ($row["override"] === "") {
        $point =  numbericValue($row["override"]);

        if($point === null || $point <0 || $marks >100 ) {
            $errors[]= "$label: Marks must be between 0 and 100. ";
            continue;
        }
    }
// offical Gp overrides the estimated mark-to-GP mapping.
    if($row["override"] === ""){
        $point = numbericValue($row["override"]);
        if($point === null || $spoint < 0 || $point > 4) {
            $errors[] = "$label: offical GP must be between 0 and 4. ";
            continue;
        }
    }else{
        $grade =gradeFor($marks,$scale);
        $point= $grade["point"];

    }

    $creadits[$s]=[
            "count" => $count,
            "credits" => $creditsTotal,
            "gpa"=>$creditsTotal > 0
                    ? $pointTotal/$creditsTotal
                    :null


    ];

    $summary[$s]=[
            "count"=>$count,
            "credits"=>$creditsTotal,
            "gpa"=>$creaditsTotal>0
                    ? $pointTotal/$creditsTotal
                    :null


    ];
    $allCredits+=$creditsTotal;
    $allWeightedPoints +=$pointsTotal;

}

$hasResults=$ispost && $errors === [];

$overall =$allCredits > 0
        ? $allWeightedPoints/$allCredits
        :null;


?>


<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">

    <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
    >

    <title>My GPA Tracker</title>

    <style>
        :root {
            color-scheme: dark;
            --background: #09111f;
            --panel: #142238;
            --border: #344862;
            --text: #edf4ff;
            --muted: #b4c4da;
            --accent: #7ae7cf;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 16px;
            background:
                    radial-gradient(
                            circle at top right,
                            #193d55,
                            transparent 45%
                    ),
                    var(--background);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            line-height: 1.7;
        }

        main {
            max-width: 1180px;
            margin: auto;
        }

        h1 {
            margin: 6px 0;
            font-size: clamp(32px, 5vw, 48px);
            line-height: 1.2;
        }

        h2 {
            margin-top: 0;
            font-size: 23px;
        }

        .eyebrow {
            margin-bottom: 8px;
            color: var(--accent);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .muted {
            color: var(--muted);
        }

        .card,
        .notice,
        .error-box {
            margin: 22px 0;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--panel);
        }

        .notice {
            background: #302a1e;
            border-color: #806a3c;
            color: #ffe1a4;
            font-size: 14px;
        }

        .notice p:last-child {
            margin-bottom: 0;
        }

        .error-box {
            background: #3c2030;
            border-color: #ca7189;
            color: #ffd7e1;
        }

        .toolbar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 24px 0 12px;
        }

        input,
        select,
        button {
            padding: 10px 12px;
            border: 1px solid #526681;
            border-radius: 9px;
            background: #0a1628;
            color: var(--text);
            font: inherit;
        }

        input {
            width: 100%;
            min-width: 85px;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            min-width: 0;
            accent-color: var(--accent);
        }

        button {
            cursor: pointer;
            border-color: var(--accent);
            background: var(--accent);
            color: #09221d;
            font-weight: bold;
        }

        button:hover {
            filter: brightness(1.1);
        }

        .secondary {
            border-color: #526681;
            background: #23374f;
            color: var(--text);
        }

        :focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 3px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 8px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 13px;
        }

        .subject-name {
            min-width: 180px;
        }

        .grade-output,
        .point-output {
            display: inline-block;
            min-width: 65px;
            font-weight: bold;
            color: var(--accent);
            white-space: nowrap;
        }

        .excluded .grade-output,
        .excluded .point-output {
            color: var(--muted);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .stats .card {
            margin-top: 0;
        }

        .gpa-number {
            display: block;
            margin: 8px 0;
            color: var(--accent);
            font-size: 44px;
            font-weight: bold;
        }

        #status {
            min-height: 28px;
            color: #a5efdc;
        }

        #status.error {
            color: #ffb7c7;
        }

        #overview {
            min-width: 440px;
        }

        details summary {
            cursor: pointer;
            font-weight: bold;
        }

        footer {
            padding: 18px 0;
            color: var(--muted);
            font-size: 13px;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .card,
            .notice,
            .error-box {
                padding: 17px;
            }

            .toolbar button {
                flex-grow: 1;
            }
        }
    </style>
</head>

<body>
<main>
    <header>
        <p class="eyebrow">MY ACADEMIC JOURNEY</p>
        <h1>GPA Tracker</h1>

        <p class="muted">
            Semesters 8 · Subjects 8 per semester · Offline ready
        </p>
    </header>

    <div class="notice">
        <strong>Estimated grades & GPA — official results නොවේ.</strong>

        <p>
            Marks ranges සඳහා UoVT Mechatronics reference එක භාවිතා කරයි.
            Numeric grade points ඔයාගේ batch එකට තහවුරු නොකළ
            provisional values වේ.
        </p>

        <p>
            CA / exam minimums, repeats සහ concessions automatic ලෙස
            තීරණය නොකරයි. අවශ්‍ය නම් නිල GP එක override කරන්න.
            S grade එක marks අනුව automatic ලෙස නිකුත් නොකරයි.
        </p>
    </div>

    <?php if ($errors !== []): ?>
        <div class="error-box" role="alert" id="server-errors">
            <strong>මේ inputs නිවැරදි කරන්න:</strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" id="gpa-form" novalidate>
        <div class="toolbar">
            <label for="semester">Semester:</label>

            <select id="semester" name="semester">
                <?php for ($s = 0; $s < 8; $s++): ?>
                    <option
                            value="<?= $s ?>"
                            <?= $selected === $s ? "selected" : "" ?>
                    >
                        Semester <?= $s + 1 ?>
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit">
                Save & Calculate GPA
            </button>

            <button type="button" class="secondary" id="export">
                Backup
            </button>

            <button type="button" class="secondary" id="import">
                Restore backup
            </button>
        </div>

        <p id="status" role="status" aria-live="polite"></p>

        <?php for ($s = 0; $s < 8; $s++): ?>
            <section
                    class="card semester-panel"
                    data-semester="<?= $s ?>"
                    <?= $selected !== $s ? "hidden" : "" ?>
            >
                <h2>Semester <?= $s + 1 ?></h2>

                <p class="muted">
                    Subject name, credits සහ final marks දාන්න.
                    Results නැති subjects හිස්ව තබන්න.
                    Non-GPA / excluded subjects සඳහා Exclude tick කරන්න.
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Credits</th>
                            <th>Final marks</th>
                            <th>Estimated grade</th>
                            <th>GP used</th>
                            <th>Exclude</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php for ($r = 0; $r < 8; $r++): ?>
                            <?php
                            $row = $data[$s][$r];
                            $prefix = "rows[$s][$r]";
                            $label = "Semester " . ($s + 1)
                                    . ", subject " . ($r + 1);
                            ?>

                            <tr class="subject-row">
                                <td><?= $r + 1 ?></td>

                                <td>
                                    <input
                                            type="text"
                                            class="subject-name"
                                            name="<?= $prefix ?>[name]"
                                            value="<?= escape($row["name"]) ?>"
                                            placeholder="Subject name"
                                            aria-label="<?= $label ?> name"
                                    >
                                </td>

                                <td>
                                    <input
                                            type="number"
                                            name="<?= $prefix ?>[credits]"
                                            value="<?= escape($row["credits"]) ?>"
                                            min="0.01"
                                            step="any"
                                            placeholder="e.g. 3"
                                            aria-label="<?= $label ?> credits"
                                    >
                                </td>

                                <td>
                                    <input
                                            type="number"
                                            class="marks-input"
                                            name="<?= $prefix ?>[marks]"
                                            value="<?= escape($row["marks"]) ?>"
                                            min="0"
                                            max="100"
                                            step="any"
                                            placeholder="0–100"
                                            aria-label="<?= $label ?> final marks"
                                    >
                                </td>

                                <td>
                                    <span class="grade-output">—</span>
                                </td>

                                <td>
                                    <span class="point-output">—</span>

                                    <details>
                                        <summary>Override</summary>

                                        <input
                                                type="number"
                                                class="override-input"
                                                name="<?= $prefix ?>[override]"
                                                value="<?= escape($row["override"]) ?>"
                                                min="0"
                                                max="4"
                                                step="any"
                                                placeholder="Official GP"
                                                aria-label="<?= $label ?> official GP override"
                                        >
                                    </details>
                                </td>

                                <td>
                                    <input
                                            type="checkbox"
                                            class="exclude-input"
                                            name="<?= $prefix ?>[exclude]"
                                            value="1"
                                            <?= $row["exclude"] ? "checked" : "" ?>
                                            aria-label="Exclude <?= $label ?> from GPA"
                                    >
                                </td>
                            </tr>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endfor; ?>
    </form>

    <input
            type="file"
            id="backup-file"
            accept=".json,application/json"
            hidden
    >

    <section id="results" <?= !$hasResults ? "hidden" : "" ?>>
        <div class="stats">
            <div class="card">
                <span id="semester-result-title">
                    Selected semester GPA
                </span>

                <strong class="gpa-number" id="semester-gpa">—</strong>

                <span id="semester-info" class="muted"></span>
            </div>

            <div class="card">
                <span>Overall credit-weighted estimate</span>

                <strong class="gpa-number" id="overall-gpa">—</strong>

                <span id="overall-info" class="muted"></span>
            </div>
        </div>

        <div class="card">
            <h2>Semester overview</h2>

            <div class="table-wrap">
                <table id="overview">
                    <thead>
                    <tr>
                        <th>Semester</th>
                        <th>Included subjects</th>
                        <th>Included credits</th>
                        <th>Estimated GPA</th>
                    </tr>
                    </thead>

                    <tbody id="overview-body"></tbody>
                </table>
            </div>

            <p class="muted">
                Results ඇතුළත් කළ subjects වලින් පමණක් ගණනය කර ඇත.
                මේක අවසන් degree GPA එකක් හෝ degree classification එකක් නොවේ.
            </p>
        </div>
    </section>

    <details class="card">
        <summary>Calculation scale — provisional</summary>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Minimum marks</th>
                    <th>Estimated grade</th>
                    <th>Assumed GP</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($scale as [$minimum, $grade, $point]): ?>
                    <tr>
                        <td><?= $minimum ?></td>
                        <td><?= escape($grade) ?></td>
                        <td><?= number_format($point, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="muted">
            ඉහළම ගැළපෙන minimum එක තෝරාගනී.
            උදාහරණයට 74.9 → A−, 75 → A.
            Marks round නොකරයි.
            Below 30 සඳහා assumed GP 0 යොදයි;
            F(CA) / F(ET) තත්ත්වය marks විතරක් අනුව තීරණය නොකරයි.
        </p>
    </details>

    <footer>
        Data save වෙන්නේ මේ browser එකේ මේ site address එකටයි.
        Browser data clear කිරීමට පෙර Backup එකක් ගන්න.
        Internet අවශ්‍ය නැහැ; PHP server එක run වෙන්න ඕනේ.
    </footer>
</main>

<script>
    "use strict";

    const form = document.getElementById("gpa-form");
    const selector = document.getElementById("semester");
    const statusBox = document.getElementById("status");
    const resultBox = document.getElementById("results");
    const filePicker = document.getElementById("backup-file");

    const scale = <?= json_encode($scale) ?>;

    const isPost = <?= json_encode($isPost) ?>;

    const summaries = <?= json_encode(
            $hasResults ? $summary : []
    ) ?>;

    const overall = <?= json_encode(
            $hasResults ? $overall : null
    ) ?>;

    const totalCredits = <?= json_encode(
            $hasResults ? $allCredits : 0
    ) ?>;

    // New storage key avoids mixing old calculator versions.
    const storageKey =
        "gpa-tracker-v3:" + window.location.pathname;

    function tell(message, error = false) {
        statusBox.textContent = message;
        statusBox.classList.toggle("error", error);
    }

    function fields() {
        return [...form.querySelectorAll("input, select")];
    }

    function collectValues() {
        const values = {};

        for (const field of fields()) {
            values[field.name] = field.type === "checkbox"
                ? field.checked
                : field.value;
        }

        return values;
    }

    function applyValues(values) {
        for (const field of fields()) {
            if (field.type === "checkbox") {
                field.checked = values[field.name];
            } else {
                field.value = values[field.name];
            }
        }
    }

    function validValues(values) {
        if (!values || typeof values !== "object" || Array.isArray(values)) {
            return false;
        }

        for (const field of fields()) {
            if (!Object.prototype.hasOwnProperty.call(values, field.name)) {
                return false;
            }

            if (field.type === "checkbox") {
                if (typeof values[field.name] !== "boolean") return false;
            } else {
                if (typeof values[field.name] !== "string") return false;
                if (values[field.name].length > 1000) return false;

                if (
                    field.type === "number" &&
                    values[field.name] !== "" &&
                    !Number.isFinite(Number(values[field.name]))
                ) {
                    return false;
                }
            }
        }

        return /^[0-7]$/.test(values.semester);
    }

    function saveDraft() {
        try {
            localStorage.setItem(
                storageKey,
                JSON.stringify(collectValues())
            );
            return true;
        } catch {
            tell(
                "Browser save failed. Backup button එකෙන් data download කරන්න.",
                true
            );
            return false;
        }
    }

    function restoreDraft() {
        try {
            const stored = localStorage.getItem(storageKey);

            if (!stored) return;

            const values = JSON.parse(stored);

            if (!validValues(values)) {
                throw new Error("Invalid saved data");
            }

            applyValues(values);

            tell(
                "Saved data loaded. GPA බලන්න Save & Calculate ඔබන්න."
            );
        } catch {
            tell(
                "Saved data load කරන්න බැරි වුණා. Backup එකක් තිබේ නම් restore කරන්න.",
                true
            );
        }
    }

    function updateRow(row) {
        const marksInput = row.querySelector(".marks-input");
        const overrideInput = row.querySelector(".override-input");
        const excluded = row.querySelector(".exclude-input").checked;

        const gradeOutput = row.querySelector(".grade-output");
        const pointOutput = row.querySelector(".point-output");

        const rawMarks = marksInput.value.trim();
        const marks = Number(rawMarks);

        row.classList.toggle("excluded", excluded);

        let grade = "—";
        let point = null;

        if (rawMarks !== "") {
            if (
                Number.isFinite(marks) &&
                marks >= 0 &&
                marks <= 100
            ) {
                const band = scale.find(
                    ([minimum]) => marks >= minimum
                );

                if (band) {
                    grade = band[1];
                    point = band[2];
                }
            } else {
                grade = "Invalid";
            }
        }

        const rawOverride = overrideInput.value.trim();

        if (rawOverride !== "") {
            const officialPoint = Number(rawOverride);

            if (
                Number.isFinite(officialPoint) &&
                officialPoint >= 0 &&
                officialPoint <= 4
            ) {
                point = officialPoint;
            } else {
                point = null;
            }
        }

        gradeOutput.textContent = grade;

        pointOutput.textContent = excluded
            ? "Excluded"
            : point === null
                ? "—"
                : point.toFixed(2);
    }

    function updateAllRows() {
        document.querySelectorAll(".subject-row").forEach(updateRow);
    }

    function formatGpa(value) {
        return value === null || value === undefined
            ? "—"
            : Number(value).toFixed(2);
    }

    function showSemester() {
        const selected = Number(selector.value);

        document.querySelectorAll(".semester-panel").forEach(panel => {
            panel.hidden =
                Number(panel.dataset.semester) !== selected;
        });

        const summary = summaries[selected];

        if (summary) {
            document.getElementById("semester-result-title").textContent =
                `Semester ${selected + 1} · estimated GPA`;

            document.getElementById("semester-gpa").textContent =
                formatGpa(summary.gpa);

            document.getElementById("semester-info").textContent =
                `${summary.count} subjects · ${summary.credits} credits`;
        }
    }

    function renderOverview() {
        document.getElementById("overall-gpa").textContent =
            formatGpa(overall);

        document.getElementById("overall-info").textContent =
            `${totalCredits} included credits`;

        const body = document.getElementById("overview-body");
        body.replaceChildren();

        summaries.forEach((summary, index) => {
            const tr = document.createElement("tr");

            const values = [
                `Semester ${index + 1}`,
                summary.count,
                summary.credits,
                formatGpa(summary.gpa)
            ];

            for (const value of values) {
                const td = document.createElement("td");
                td.textContent = value;
                tr.append(td);
            }

            body.append(tr);
        });
    }

    selector.addEventListener("change", () => {
        showSemester();
        saveDraft();
    });

    form.addEventListener("input", event => {
        if (event.target === selector) return;

        const row = event.target.closest(".subject-row");

        if (row) {
            updateRow(row);
        }

        // Old GPA must not remain visible after marks/credits change.
        resultBox.hidden = true;

        const errorBox = document.getElementById("server-errors");

        if (errorBox) {
            errorBox.hidden = true;
        }

        if (saveDraft()) {
            tell(
                "Draft saved. GPA update කරන්න Save & Calculate ඔබන්න."
            );
        }
    });

    form.addEventListener("submit", () => {
        saveDraft();
    });

    document.getElementById("export").addEventListener("click", () => {
        const backup = {
            version: 3,
            values: collectValues()
        };

        const blob = new Blob(
            [JSON.stringify(backup, null, 2)],
            { type: "application/json" }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");

        link.href = url;
        link.download = "my-gpa-backup.json";
        document.body.append(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    document.getElementById("import").addEventListener("click", () => {
        filePicker.click();
    });

    filePicker.addEventListener("change", async () => {
        const file = filePicker.files[0];

        if (!file) return;

        try {
            if (file.size > 1000000) {
                throw new Error("Backup file එක විශාල වැඩියි.");
            }

            const backup = JSON.parse(await file.text());

            if (
                backup.version !== 3 ||
                !validValues(backup.values)
            ) {
                throw new Error(
                    "මේ calculator version එකට ගැළපෙන backup එකක් නොවේ."
                );
            }

            if (!window.confirm(
                "දැනට තිබෙන entries වෙනුවට backup data දාන්නද?"
            )) {
                return;
            }

            applyValues(backup.values);
            updateAllRows();
            showSemester();
            resultBox.hidden = true;

            const errorBox = document.getElementById("server-errors");

            if (errorBox) errorBox.hidden = true;

            if (saveDraft()) {
                tell(
                    "Backup restored. Save & Calculate ඔබන්න."
                );
            }
        } catch (error) {
            tell(error.message, true);
        } finally {
            filePicker.value = "";
        }
    });

    // Do not replace freshly submitted data with an older browser draft.
    if (isPost) {
        if (saveDraft()) {
            tell("Entered data saved in this browser.");
        }
    } else {
        restoreDraft();
    }

    updateAllRows();
    renderOverview();
    showSemester();
</script>
</body>
</html>