<?php

declare(strict_types=1);

use Pest\Browser\Playwright\Client;
use Pest\Browser\Playwright\Playwright;

afterEach(fn () => Playwright::setLaunchOptions([]));

describe('with the Playwright class', function (): void {

    test('the getter returns an empty array by default', function (): void {
        $response = Playwright::getLaunchOptions();
        expect($response)->toBeArray();
        expect($response)->toHaveCount(0);
    });

    test('custom options can be set and returned', function (): void {
        $launchOptions = [
            'nested' => [
                '--'.fake()->slug(),
            ],
            '--'.fake()->slug(),
        ];
        Playwright::setLaunchOptions($launchOptions);
        expect(Playwright::getLaunchOptions())->toBe($launchOptions);
    });
});

describe('with the Client class', function (): void {

    beforeEach(fn ():array => $this->expectedDefaults = [
        'headless' => true,
        'ignoreHTTPSErrors' => true,
        'bypassCSP' => true,
    ]);

    test('the default values are as expected', function (): void {
        $client = new Client;
        expect($client->getDefaultLaunchOptions())->toBe($this->expectedDefaults);
        expect($client->getLaunchOptions())->toBe($this->expectedDefaults);
    });

    it('custom options are included when set', function (): void {
        $additonal = [fake()->slug, fake()->slug()];
        Playwright::setLaunchOptions($additonal);

        $options = new Client()->getLaunchOptions();
        expect($options)->toHaveCount(
            count($this->expectedDefaults) + count($additonal)
        );

        foreach ($additonal as $option) {
            expect($options)->toContain($option);
        }
    });

});
