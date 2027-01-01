<?php

namespace App\Models;

use App\Core\Model;

class Stats extends Model
{
    public function site(): array
    {
        return $this->one(
            "SELECT
                (SELECT COUNT(*) FROM words w JOIN decks d ON d.id = w.deck_id
                    WHERE d.visibility = 'public' AND w.archived_at IS NULL) AS words,
                (SELECT COUNT(*) FROM decks WHERE visibility = 'public') AS decks,
                (SELECT COUNT(DISTINCT language) FROM decks WHERE visibility = 'public') AS languages"
        ) ?? [];
    }

    public function languages(): array
    {
        return $this->all(
            "SELECT d.language, COUNT(w.id) AS words_count
             FROM decks d JOIN words w ON w.deck_id = d.id AND w.archived_at IS NULL
             WHERE d.visibility = 'public' GROUP BY d.language ORDER BY words_count DESC, d.language"
        );
    }

    public function admin(): array
    {
        return $this->one(
            'SELECT (SELECT COUNT(*) FROM users) AS users, (SELECT COUNT(*) FROM decks) AS decks,
                (SELECT COUNT(*) FROM words WHERE archived_at IS NULL) AS words,
                (SELECT COUNT(*) FROM exercises WHERE DATE(started_at) = CURDATE()) AS today,
                (SELECT COUNT(*) FROM messages WHERE is_read = 0) AS unread'
        ) ?? [];
    }
}
