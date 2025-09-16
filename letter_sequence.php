<?php
function monthToRoman($m){
    $rm = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    return $rm[$m-1];
}

/** 
 * $pdo = PDO instance (InnoDB autocommit off support)
 * $division_code = 'BIDIK' (tujuan atau code yang kamu mau)
 */
function generateLetterNumber(PDO $pdo, string $division_code) : string {
    $year = (int) date('Y');
    $month = (int) date('n');

    try {
        $pdo->beginTransaction();

        // lock row for this year+division
        $stmt = $pdo->prepare("SELECT last_seq FROM letter_sequence WHERE year = :y AND division_code = :d FOR UPDATE");
        $stmt->execute([':y'=>$year, ':d'=>$division_code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $seq = (int)$row['last_seq'] + 1;
            $upd = $pdo->prepare("UPDATE letter_sequence SET last_seq = :s WHERE year = :y AND division_code = :d");
            $upd->execute([':s'=>$seq, ':y'=>$year, ':d'=>$division_code]);
        } else {
            $seq = 1;
            $ins = $pdo->prepare("INSERT INTO letter_sequence (year, division_code, last_seq) VALUES (:y, :d, :s)");
            $ins->execute([':y'=>$year, ':d'=>$division_code, ':s'=>$seq]);
        }

        $pdo->commit();

        $seq_padded = str_pad($seq, 3, '0', STR_PAD_LEFT);
        $rom = monthToRoman($month);
        return "{$seq_padded}/{$division_code}/{$rom}/{$year}";
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}
