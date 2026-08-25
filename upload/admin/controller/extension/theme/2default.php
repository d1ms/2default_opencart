<?php
// *	@source		See SOURCE.txt for source and other copyright.
// *	@license	GNU General Public License version 3; see LICENSE.txt

class ControllerExtensionTheme2default extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/theme/2default');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('theme_2default', $this->request->post, $this->request->get['store_id']);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true));
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['product_limit'])) {
			$data['error_product_limit'] = $this->error['product_limit'];
		} else {
			$data['error_product_limit'] = '';
		}

		if (isset($this->error['product_description_length'])) {
			$data['error_product_description_length'] = $this->error['product_description_length'];
		} else {
			$data['error_product_description_length'] = '';
		}

		if (isset($this->error['image_category'])) {
			$data['error_image_category'] = $this->error['image_category'];
		} else {
			$data['error_image_category'] = '';
		}

		if (isset($this->error['image_manufacturer'])) {
			$data['error_image_manufacturer'] = $this->error['image_manufacturer'];
		} else {
			$data['error_image_manufacturer'] = '';
		}

		if (isset($this->error['image_thumb'])) {
			$data['error_image_thumb'] = $this->error['image_thumb'];
		} else {
			$data['error_image_thumb'] = '';
		}

		if (isset($this->error['image_popup'])) {
			$data['error_image_popup'] = $this->error['image_popup'];
		} else {
			$data['error_image_popup'] = '';
		}

		if (isset($this->error['image_product'])) {
			$data['error_image_product'] = $this->error['image_product'];
		} else {
			$data['error_image_product'] = '';
		}

		if (isset($this->error['image_additional'])) {
			$data['error_image_additional'] = $this->error['image_additional'];
		} else {
			$data['error_image_additional'] = '';
		}

		if (isset($this->error['image_related'])) {
			$data['error_image_related'] = $this->error['image_related'];
		} else {
			$data['error_image_related'] = '';
		}

		if (isset($this->error['image_compare'])) {
			$data['error_image_compare'] = $this->error['image_compare'];
		} else {
			$data['error_image_compare'] = '';
		}

		if (isset($this->error['image_wishlist'])) {
			$data['error_image_wishlist'] = $this->error['image_wishlist'];
		} else {
			$data['error_image_wishlist'] = '';
		}

		if (isset($this->error['image_cart'])) {
			$data['error_image_cart'] = $this->error['image_cart'];
		} else {
			$data['error_image_cart'] = '';
		}

		if (isset($this->error['image_location'])) {
			$data['error_image_location'] = $this->error['image_location'];
		} else {
			$data['error_image_location'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/theme/2default', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $this->request->get['store_id'], true)
		);

		$data['action'] = $this->url->link('extension/theme/2default', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $this->request->get['store_id'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true);

		if (isset($this->request->get['store_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$setting_info = $this->model_setting_setting->getSetting('theme_2default', $this->request->get['store_id']);
		}

		if (isset($this->request->post['theme_2default_status'])) {
			$data['theme_2default_status'] = $this->request->post['theme_2default_status'];
		} elseif (isset($setting_info['theme_2default_status'])) {
			$data['theme_2default_status'] = $setting_info['theme_2default_status'];
		} else {
			$data['theme_2default_status'] = '';
		}

		if (isset($this->request->post['theme_2default_product_limit'])) {
			$data['theme_2default_product_limit'] = $this->request->post['theme_2default_product_limit'];
		} elseif (isset($setting_info['theme_2default_product_limit'])) {
			$data['theme_2default_product_limit'] = $setting_info['theme_2default_product_limit'];
		} else {
			$data['theme_2default_product_limit'] = 15;
		}

		if (isset($this->request->post['theme_2default_product_description_length'])) {
			$data['theme_2default_product_description_length'] = $this->request->post['theme_2default_product_description_length'];
		} elseif (isset($setting_info['theme_2default_product_description_length'])) {
			$data['theme_2default_product_description_length'] = $setting_info['theme_2default_product_description_length'];
		} else {
			$data['theme_2default_product_description_length'] = 100;
		}

		if (isset($this->request->post['theme_2default_image_category_width'])) {
			$data['theme_2default_image_category_width'] = $this->request->post['theme_2default_image_category_width'];
		} elseif (isset($setting_info['theme_2default_image_category_width'])) {
			$data['theme_2default_image_category_width'] = $setting_info['theme_2default_image_category_width'];
		} else {
			$data['theme_2default_image_category_width'] = 80;
		}

		if (isset($this->request->post['theme_2default_image_category_height'])) {
			$data['theme_2default_image_category_height'] = $this->request->post['theme_2default_image_category_height'];
		} elseif (isset($setting_info['theme_2default_image_category_height'])) {
			$data['theme_2default_image_category_height'] = $setting_info['theme_2default_image_category_height'];
		} else {
			$data['theme_2default_image_category_height'] = 80;
		}

		if (isset($this->request->post['theme_2default_image_manufacturer_width'])) {
			$data['theme_2default_image_manufacturer_width'] = $this->request->post['theme_2default_image_manufacturer_width'];
		} elseif (isset($setting_info['theme_2default_image_manufacturer_width'])) {
			$data['theme_2default_image_manufacturer_width'] = $setting_info['theme_2default_image_manufacturer_width'];
		} else {
			$data['theme_2default_image_manufacturer_width'] = 80;
		}

		if (isset($this->request->post['theme_2default_image_manufacturer_height'])) {
			$data['theme_2default_image_manufacturer_height'] = $this->request->post['theme_2default_image_manufacturer_height'];
		} elseif (isset($setting_info['theme_2default_image_manufacturer_height'])) {
			$data['theme_2default_image_manufacturer_height'] = $setting_info['theme_2default_image_manufacturer_height'];
		} else {
			$data['theme_2default_image_manufacturer_height'] = 80;
		}

		if (isset($this->request->post['theme_2default_image_thumb_width'])) {
			$data['theme_2default_image_thumb_width'] = $this->request->post['theme_2default_image_thumb_width'];
		} elseif (isset($setting_info['theme_2default_image_thumb_width'])) {
			$data['theme_2default_image_thumb_width'] = $setting_info['theme_2default_image_thumb_width'];
		} else {
			$data['theme_2default_image_thumb_width'] = 228;
		}

		if (isset($this->request->post['theme_2default_image_thumb_height'])) {
			$data['theme_2default_image_thumb_height'] = $this->request->post['theme_2default_image_thumb_height'];
		} elseif (isset($setting_info['theme_2default_image_thumb_height'])) {
			$data['theme_2default_image_thumb_height'] = $setting_info['theme_2default_image_thumb_height'];
		} else {
			$data['theme_2default_image_thumb_height'] = 228;
		}

		if (isset($this->request->post['theme_2default_image_popup_width'])) {
			$data['theme_2default_image_popup_width'] = $this->request->post['theme_2default_image_popup_width'];
		} elseif (isset($setting_info['theme_2default_image_popup_width'])) {
			$data['theme_2default_image_popup_width'] = $setting_info['theme_2default_image_popup_width'];
		} else {
			$data['theme_2default_image_popup_width'] = 500;
		}

		if (isset($this->request->post['theme_2default_image_popup_height'])) {
			$data['theme_2default_image_popup_height'] = $this->request->post['theme_2default_image_popup_height'];
		} elseif (isset($setting_info['theme_2default_image_popup_height'])) {
			$data['theme_2default_image_popup_height'] = $setting_info['theme_2default_image_popup_height'];
		} else {
			$data['theme_2default_image_popup_height'] = 500;
		}

		if (isset($this->request->post['theme_2default_image_product_width'])) {
			$data['theme_2default_image_product_width'] = $this->request->post['theme_2default_image_product_width'];
		} elseif (isset($setting_info['theme_2default_image_product_width'])) {
			$data['theme_2default_image_product_width'] = $setting_info['theme_2default_image_product_width'];
		} else {
			$data['theme_2default_image_product_width'] = 228;
		}

		if (isset($this->request->post['theme_2default_image_product_height'])) {
			$data['theme_2default_image_product_height'] = $this->request->post['theme_2default_image_product_height'];
		} elseif (isset($setting_info['theme_2default_image_product_height'])) {
			$data['theme_2default_image_product_height'] = $setting_info['theme_2default_image_product_height'];
		} else {
			$data['theme_2default_image_product_height'] = 228;
		}

		if (isset($this->request->post['theme_2default_image_additional_width'])) {
			$data['theme_2default_image_additional_width'] = $this->request->post['theme_2default_image_additional_width'];
		} elseif (isset($setting_info['theme_2default_image_additional_width'])) {
			$data['theme_2default_image_additional_width'] = $setting_info['theme_2default_image_additional_width'];
		} else {
			$data['theme_2default_image_additional_width'] = 74;
		}

		if (isset($this->request->post['theme_2default_image_additional_height'])) {
			$data['theme_2default_image_additional_height'] = $this->request->post['theme_2default_image_additional_height'];
		} elseif (isset($setting_info['theme_2default_image_additional_height'])) {
			$data['theme_2default_image_additional_height'] = $setting_info['theme_2default_image_additional_height'];
		} else {
			$data['theme_2default_image_additional_height'] = 74;
		}

		if (isset($this->request->post['theme_2default_image_related_width'])) {
			$data['theme_2default_image_related_width'] = $this->request->post['theme_2default_image_related_width'];
		} elseif (isset($setting_info['theme_2default_image_related_width'])) {
			$data['theme_2default_image_related_width'] = $setting_info['theme_2default_image_related_width'];
		} else {
			$data['theme_2default_image_related_width'] = 80;
		}

		if (isset($this->request->post['theme_2default_image_related_height'])) {
			$data['theme_2default_image_related_height'] = $this->request->post['theme_2default_image_related_height'];
		} elseif (isset($setting_info['theme_2default_image_related_height'])) {
			$data['theme_2default_image_related_height'] = $setting_info['theme_2default_image_related_height'];
		} else {
			$data['theme_2default_image_related_height'] = 80;
		}

		if (isset($this->request->post['theme_2default_image_compare_width'])) {
			$data['theme_2default_image_compare_width'] = $this->request->post['theme_2default_image_compare_width'];
		} elseif (isset($setting_info['theme_2default_image_compare_width'])) {
			$data['theme_2default_image_compare_width'] = $setting_info['theme_2default_image_compare_width'];
		} else {
			$data['theme_2default_image_compare_width'] = 90;
		}

		if (isset($this->request->post['theme_2default_image_compare_height'])) {
			$data['theme_2default_image_compare_height'] = $this->request->post['theme_2default_image_compare_height'];
		} elseif (isset($setting_info['theme_2default_image_compare_height'])) {
			$data['theme_2default_image_compare_height'] = $setting_info['theme_2default_image_compare_height'];
		} else {
			$data['theme_2default_image_compare_height'] = 90;
		}

		if (isset($this->request->post['theme_2default_image_wishlist_width'])) {
			$data['theme_2default_image_wishlist_width'] = $this->request->post['theme_2default_image_wishlist_width'];
		} elseif (isset($setting_info['theme_2default_image_wishlist_width'])) {
			$data['theme_2default_image_wishlist_width'] = $setting_info['theme_2default_image_wishlist_width'];
		} else {
			$data['theme_2default_image_wishlist_width'] = 47;
		}

		if (isset($this->request->post['theme_2default_image_wishlist_height'])) {
			$data['theme_2default_image_wishlist_height'] = $this->request->post['theme_2default_image_wishlist_height'];
		} elseif (isset($setting_info['theme_2default_image_wishlist_height'])) {
			$data['theme_2default_image_wishlist_height'] = $setting_info['theme_2default_image_wishlist_height'];
		} else {
			$data['theme_2default_image_wishlist_height'] = 47;
		}

		if (isset($this->request->post['theme_2default_image_cart_width'])) {
			$data['theme_2default_image_cart_width'] = $this->request->post['theme_2default_image_cart_width'];
		} elseif (isset($setting_info['theme_2default_image_cart_width'])) {
			$data['theme_2default_image_cart_width'] = $setting_info['theme_2default_image_cart_width'];
		} else {
			$data['theme_2default_image_cart_width'] = 47;
		}

		if (isset($this->request->post['theme_2default_image_cart_height'])) {
			$data['theme_2default_image_cart_height'] = $this->request->post['theme_2default_image_cart_height'];
		} elseif (isset($setting_info['theme_2default_image_cart_height'])) {
			$data['theme_2default_image_cart_height'] = $setting_info['theme_2default_image_cart_height'];
		} else {
			$data['theme_2default_image_cart_height'] = 47;
		}

		if (isset($this->request->post['theme_2default_image_location_width'])) {
			$data['theme_2default_image_location_width'] = $this->request->post['theme_2default_image_location_width'];
		} elseif (isset($setting_info['theme_2default_image_location_width'])) {
			$data['theme_2default_image_location_width'] = $setting_info['theme_2default_image_location_width'];
		} else {
			$data['theme_2default_image_location_width'] = 268;
		}

		if (isset($this->request->post['theme_2default_image_location_height'])) {
			$data['theme_2default_image_location_height'] = $this->request->post['theme_2default_image_location_height'];
		} elseif (isset($setting_info['theme_2default_image_location_height'])) {
			$data['theme_2default_image_location_height'] = $setting_info['theme_2default_image_location_height'];
		} else {
			$data['theme_2default_image_location_height'] = 50;
		}

		// Color settings
		$colors = array(
			'color_primary'       => '#004ac6',
			'color_primary_hover' => '#003ea8',
			'color_accent'        => '#2563eb',
			'color_accent_hover'  => '#1d4ed8',
			'color_surface'       => '#faf8ff',
			'color_surface_2'     => '#f2f3ff',
			'color_surface_3'     => '#eaedff',
			'color_header_bg'     => 'rgba(250, 248, 255, 0.9)',
			'color_border'        => '#c3c6d7',
			'color_ink'           => '#131b2e',
			'color_ink_2'         => '#434655',
			'color_icon'          => '#505f76'
		);

		foreach ($colors as $key => $default) {
			$setting_key = 'theme_2default_' . $key;
			if (isset($this->request->post[$setting_key])) {
				$data[$setting_key] = $this->request->post[$setting_key];
			} elseif (isset($setting_info[$setting_key])) {
				$data[$setting_key] = $setting_info[$setting_key];
			} else {
				$data[$setting_key] = $default;
			}
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/theme/2default', $data));
	}

	public function install() {
		// extension/extension/theme.php::install() already grants access/modify
		// on extension/theme/2default before calling this method — only the
		// companion Design > Hero Containers route needs its own grant here.
		$this->load->model('user/user_group');

		$this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'design/hero');
		$this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'design/hero');

		$this->load->model('design/hero');
		$this->model_design_hero->install();

		// 1. Relocate the account module to content_top on every Account layout
		$account_layouts = $this->db->query("SELECT DISTINCT `layout_id` FROM `" . DB_PREFIX . "layout_route` WHERE `route` LIKE 'account%'");

		foreach ($account_layouts->rows as $account_layout) {
			$layout_id = (int)$account_layout['layout_id'];

			$check = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "layout_module` WHERE `layout_id` = '" . $layout_id . "' AND `code` = 'account'");

			if ($check->row['total'] > 0) {
				$this->db->query("UPDATE `" . DB_PREFIX . "layout_module` SET `position` = 'content_top', `sort_order` = 0 WHERE `layout_id` = '" . $layout_id . "' AND `code` = 'account'");
			} else {
				$this->db->query("INSERT INTO `" . DB_PREFIX . "layout_module` SET `layout_id` = '" . $layout_id . "', `code` = 'account', `position` = 'content_top', `sort_order` = 0");
			}
		}

		// 2. Seed a demo Hero promo block on the homepage, once
		$hero_query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "hero`");

		if ($hero_query->row['total'] == 0) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "hero` SET `name` = 'Demo Hero — Home Top', `image` = 'catalog/Без имени.png', `status` = 1, `date_added` = NOW()");

			$hero_id = $this->db->getLastId();

			$languages_query = $this->db->query("SELECT `language_id`, `code` FROM `" . DB_PREFIX . "language`");

			foreach ($languages_query->rows as $lang) {
				$code = strtolower($lang['code']);

				if (strpos($code, 'ru') !== false) {
					$eyebrow       = 'Новая коллекция 2026';
					$title         = 'Стиль, который двигается вместе с вами';
					$description   = 'Свежие поступления каждую неделю — качественные вещи по честным ценам, с доставкой по всей стране.';
					$button_1_text = 'Смотреть каталог';
					$button_1_link = 'index.php?route=product/category&path=20';
					$button_2_text = 'Акции';
					$button_2_link = 'index.php?route=product/special';
				} else {
					$eyebrow       = '2026 Collection';
					$title         = 'Style that moves with you';
					$description   = 'Fresh arrivals every week — quality pieces at honest prices, delivered nationwide.';
					$button_1_text = 'Shop the catalog';
					$button_1_link = 'index.php?route=product/category&path=20';
					$button_2_text = 'Special offers';
					$button_2_link = 'index.php?route=product/special';
				}

				$this->db->query("INSERT INTO `" . DB_PREFIX . "hero_description` SET
					`hero_id` = '" . (int)$hero_id . "',
					`language_id` = '" . (int)$lang['language_id'] . "',
					`eyebrow` = '" . $this->db->escape($eyebrow) . "',
					`title` = '" . $this->db->escape($title) . "',
					`description` = '" . $this->db->escape($description) . "',
					`button_1_text` = '" . $this->db->escape($button_1_text) . "',
					`button_1_link` = '" . $this->db->escape($button_1_link) . "',
					`button_2_text` = '" . $this->db->escape($button_2_text) . "',
					`button_2_link` = '" . $this->db->escape($button_2_link) . "'
				");
			}

			$module_setting = json_encode(array(
				'name'    => 'Hero Demo',
				'hero_id' => (string)$hero_id,
				'status'  => '1'
			));

			$this->db->query("INSERT INTO `" . DB_PREFIX . "module` SET `name` = 'Hero Demo', `code` = 'hero', `setting` = '" . $this->db->escape($module_setting) . "'");

			$module_id = $this->db->getLastId();

			$layout_query = $this->db->query("SELECT `layout_id` FROM `" . DB_PREFIX . "layout_route` WHERE `route` = 'common/home' LIMIT 1");
			$layout_id = !empty($layout_query->row['layout_id']) ? (int)$layout_query->row['layout_id'] : 1;

			$module_code = 'hero.' . $module_id;

			$check_layout = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "layout_module` WHERE `layout_id` = '" . $layout_id . "' AND `code` = '" . $this->db->escape($module_code) . "'");

			if ($check_layout->row['total'] == 0) {
				$this->db->query("INSERT INTO `" . DB_PREFIX . "layout_module` SET `layout_id` = '" . $layout_id . "', `code` = '" . $this->db->escape($module_code) . "', `position` = 'content_top', `sort_order` = 0");
			}
		}
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/theme/2default')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if (!$this->request->post['theme_2default_product_limit']) {
			$this->error['product_limit'] = $this->language->get('error_limit');
		}

		if (!$this->request->post['theme_2default_product_description_length']) {
			$this->error['product_description_length'] = $this->language->get('error_limit');
		}

		if (!$this->request->post['theme_2default_image_category_width'] || !$this->request->post['theme_2default_image_category_height']) {
			$this->error['image_category'] = $this->language->get('error_image_category');
		}

		if (!$this->request->post['theme_2default_image_manufacturer_width'] || !$this->request->post['theme_2default_image_manufacturer_height']) {
			$this->error['image_manufacturer'] = $this->language->get('error_image_manufacturer');
		}

		if (!$this->request->post['theme_2default_image_thumb_width'] || !$this->request->post['theme_2default_image_thumb_height']) {
			$this->error['image_thumb'] = $this->language->get('error_image_thumb');
		}

		if (!$this->request->post['theme_2default_image_popup_width'] || !$this->request->post['theme_2default_image_popup_height']) {
			$this->error['image_popup'] = $this->language->get('error_image_popup');
		}

		if (!$this->request->post['theme_2default_image_product_width'] || !$this->request->post['theme_2default_image_product_height']) {
			$this->error['image_product'] = $this->language->get('error_image_product');
		}

		if (!$this->request->post['theme_2default_image_additional_width'] || !$this->request->post['theme_2default_image_additional_height']) {
			$this->error['image_additional'] = $this->language->get('error_image_additional');
		}

		if (!$this->request->post['theme_2default_image_related_width'] || !$this->request->post['theme_2default_image_related_height']) {
			$this->error['image_related'] = $this->language->get('error_image_related');
		}

		if (!$this->request->post['theme_2default_image_compare_width'] || !$this->request->post['theme_2default_image_compare_height']) {
			$this->error['image_compare'] = $this->language->get('error_image_compare');
		}

		if (!$this->request->post['theme_2default_image_wishlist_width'] || !$this->request->post['theme_2default_image_wishlist_height']) {
			$this->error['image_wishlist'] = $this->language->get('error_image_wishlist');
		}

		if (!$this->request->post['theme_2default_image_cart_width'] || !$this->request->post['theme_2default_image_cart_height']) {
			$this->error['image_cart'] = $this->language->get('error_image_cart');
		}

		if (!$this->request->post['theme_2default_image_location_width'] || !$this->request->post['theme_2default_image_location_height']) {
			$this->error['image_location'] = $this->language->get('error_image_location');
		}

		return !$this->error;
	}
}
