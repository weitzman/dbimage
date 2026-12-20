<?php

declare(strict_types=1);

namespace Drupal\Tests\dbimage\ExistingSiteJavascript;

use Drupal\taxonomy\Entity\Vocabulary;
use weitzman\DrupalTestTraits\ExistingSiteSelenium2DriverTestBase;

/**
 * A trivial WebDriver test: tag autocomplete on the article form.
 */
class AutocompleteTest extends ExistingSiteSelenium2DriverTestBase
{
    /**
     * Types part of a tag name and waits for the Ajax suggestion.
     */
    public function testTagAutocomplete(): void
    {
        // Both entities are deleted automatically at the end of the test.
        $term_name = 'DTT' . $this->randomMachineName();
        $this->createTerm(Vocabulary::load('tags'), ['name' => $term_name]);
        $author = $this->createUser(['create article content']);

        $this->drupalLogin($author);
        $this->drupalGet('/node/add/article');
        $tags = $this->getCurrentPage()->findField('field_tags[target_id]');
        $this->assertNotNull($tags);
        $tags->setValue(substr($term_name, 0, -1));
        $tags->keyDown(substr($term_name, -1));

        $suggestion = $this->assertSession()->waitForElementVisible('css', '.ui-autocomplete li');
        $this->assertNotNull($suggestion, 'An autocomplete suggestion appeared.');
        $this->assertStringContainsString($term_name, $suggestion->getText());
        $suggestion->click();
        $this->assertStringContainsString($term_name, $tags->getValue());
    }
}
