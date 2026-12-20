<?php
namespace Sy\Bootstrap\Component\Link;

use Sy\Bootstrap\Component\Form\Crud\Delete;
use Sy\Bootstrap\Component\Icon;

class Div extends \Sy\Component\WebComponent {

	/**
	 * @var string
	 */
	private const DEFAULT_BRAND = 'website';

	/**
	 * @var array
	 */
	private $links;

	/**
	 * @var boolean
	 */
	private $isEdition;

	/**
	 * @param int $id
	 * @param boolean $isEdition
	 */
	public function __construct($id, $isEdition = false) {
		parent::__construct();

		$service = \Project\Service\Container::getInstance();
		$this->links = $service->link->retrieveAll(['WHERE' => ['tag' => $id]]);
		$this->isEdition = $isEdition;

		$this->setTemplateFile(__DIR__ . '/Div.html');

		$this->mount(function () {
			$this->init();
		});
	}

	/**
	 * @return boolean
	 */
	public function isEmpty() {
		return empty($this->links);
	}

	private function init() {
		$brands = [
			'website'      => ['title' => $this->_('Website'), 'icon' => 'globe'],
			'facebook'     => ['title' => 'Facebook',          'icon' => 'facebook-f'],
			'instagram'    => ['title' => 'Instagram',         'icon' => 'instagram'],
			'twitter'      => ['title' => 'Twitter',           'icon' => 'twitter'],
			'youtube'      => ['title' => 'Youtube',           'icon' => 'youtube'],
			'vine'         => ['title' => 'Vine',              'icon' => 'vine'],
			'tumblr'       => ['title' => 'Tumblr',            'icon' => 'tumblr'],
			'android'      => ['title' => 'Android',           'icon' => 'android'],
			'apple'        => ['title' => 'Apple',             'icon' => 'apple'],
			'tripadvisor'  => ['title' => 'Tripadvisor',       'icon' => 'tripadvisor'],
			'yelp'         => ['title' => 'Yelp',              'icon' => 'yelp'],
			'pinterest'    => ['title' => 'Pinterest',         'icon' => 'pinterest'],
			'amazon'       => ['title' => 'Amazon',            'icon' => 'amazon'],
			'etsy'         => ['title' => 'Etsy',              'icon' => 'etsy'],
			'foursquare'   => ['title' => 'Foursquare',        'icon' => 'foursquare'],
			'linkedin'     => ['title' => 'LinkedIn',          'icon' => 'linkedin'],
			'snapchat'     => ['title' => 'Snapchat',          'icon' => 'snapchat'],
			'twitch'       => ['title' => 'Twitch',            'icon' => 'twitch'],
			'viadeo'       => ['title' => 'Viadeo',            'icon' => 'viadeo'],
			'vimeo'        => ['title' => 'Vimeo',             'icon' => 'vimeo'],
			'airbnb'       => ['title' => 'Airbnb',            'icon' => 'airbnb'],
			'blogger'      => ['title' => 'Blogger',           'icon' => 'blogger'],
			'discord'      => ['title' => 'Discord',           'icon' => 'discord'],
			'github'       => ['title' => 'Github',            'icon' => 'github'],
			'whatsapp'     => ['title' => 'Whatsapp',          'icon' => 'whatsapp'],
			'telegram'     => ['title' => 'Telegram',          'icon' => 'telegram'],
			'tiktok'       => ['title' => 'Tik Tok',           'icon' => 'tiktok'],
		];

		foreach ($this->links as $link) {
			// The icon column may be null, empty or hold a brand unknown to this
			// package: never build an Icon with an undefined name
			$name = (string) ($link['icon'] ?? '');
			if ($name === '') $name = self::DEFAULT_BRAND;
			$brand = $brands[$name] ?? null;
			$this->setVars([
				'ID'          => $link['id'],
				'BRAND'       => $name,
				'ICON'        => new Icon($brand['icon'] ?? $name),
				'URL'         => $link['url'],
				'TITLE'       => $brand['title'] ?? ucwords(str_replace('-', ' ', $name)),
				'PROP'        => $name === self::DEFAULT_BRAND ? 'itemprop="url"' : '',
				'INPUT_GROUP' => '',
			]);
			if ($this->isEdition) {
				$this->setVars([
					'INPUT_GROUP' => 'input-group mb-1',
				]);
				$this->setComponent('DELETE', new Delete(
					'link',
					['id' => $link['id']],
					[
						'selector' => '[data-link-id="' . $this->post('id', $link['id']) . '"]',
						'button-attributes' => [
							'class' => 'btn-sm rounded-start-0',
							'data-bs-title' => $this->_('Delete link'),
							'data-bs-placement' => 'auto',
						],
					]
				));
				$this->setBlock('DELETE_BLOCK');
			}
			$this->setBlock('LINK_BLOCK');
		}
	}

}