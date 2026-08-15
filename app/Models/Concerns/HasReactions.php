<?php

namespace App\Models\Concerns;

/**
 * Heart/like behaviour shared by news, events, forum threads and every
 * comment type. `liked_by` holds the alumni ids that reacted, and
 * `heart_count` is kept in sync so list views can sort without a join.
 */
trait HasReactions
{
    public function likedBySet(): array
    {
        return array_map('intval', $this->liked_by ?? []);
    }

    public function isLikedBy(?int $alumniId): bool
    {
        return $alumniId !== null && in_array($alumniId, $this->likedBySet(), true);
    }

    /**
     * Add or remove a reaction and persist the new count.
     *
     * @return bool the resulting liked state for this alumni
     */
    public function toggleReaction(int $alumniId): bool
    {
        $likes = $this->likedBySet();
        $liked = in_array($alumniId, $likes, true);

        $likes = $liked
            ? array_values(array_diff($likes, [$alumniId]))
            : [...$likes, $alumniId];

        $this->forceFill([
            'liked_by' => $likes,
            'heart_count' => count($likes),
        ])->save();

        return ! $liked;
    }
}
