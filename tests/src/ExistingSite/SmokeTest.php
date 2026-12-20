<?php

declare(strict_types=1);

namespace Drupal\Tests\dbimage\ExistingSite;

use weitzman\DrupalTestTraits\ExistingSiteBase;

/**
 * A trivial Drupal Test Traits test against the already-installed site.
 */
class SmokeTest extends ExistingSiteBase
{
    /**
     * Creates a page node and views it as its (logged in) author.
     */
    public function testCreateAndViewNode(): void
    {
        // Both entities are deleted automatically at the end of the test.
        $author = $this->createUser();
        $title = 'DTT ' . $this->randomMachineName();
        $node = $this->createNode([
            'title' => $title,
            'type' => 'page',
            'uid' => $author->id(),
            'moderation_state' => 'published',
        ]);
        $this->assertTrue($node->isPublished());

        $this->drupalLogin($author);
        $this->drupalGet($node->toUrl());
        $this->assertSession()->statusCodeEquals(200);
        $this->assertSession()->pageTextContains($title);
    }
}
