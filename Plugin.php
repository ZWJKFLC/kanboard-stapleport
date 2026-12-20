<?php
declare(strict_types=1);

namespace Kanboard\Plugin\Stapleport;

use Kanboard\Core\Plugin\Base;
use Stapleport\Tips\Tips;

require_once __DIR__.'/src/Tips.php';

class Plugin extends Base
{
    public function initialize()
    {
        $this->template->hook->attach('template:board:table:column:before-header-row', 'Stapleport:sponsor', [
            'sponsor' => function () {
                static $shown = false;
                if ($shown || $this->router->getPlugin() !== '' || $this->router->getController() !== 'BoardViewController'
                    || $this->router->getAction() !== 'readonly') {
                    return '';
                }
                $shown = true;
                $project = $this->sponsoredProject();
                if (!$project || $this->request->getStringParam('token') !== $project['token']) {
                    return '';
                }
                return Tips::button($this->helper->url->dir(), $this->proof($project));
            },
        ]);
    }

    private function sponsoredProject(): ?array
    {
        $id = (string)getenv('SP_PROJECT_ID');
        if (!preg_match('/^[1-9][0-9]*$/D', $id)) {
            return null;
        }
        $project = $this->projectModel->getById((int)$id);
        return !empty($project['is_active']) && !empty($project['is_public']) && !empty($project['token'])
            && (string)$project['id'] === $id ? $project : null;
    }

    private function proof(array $project): string
    {
        if (!session_exists('stapleport_sponsor_key')) {
            session_set('stapleport_sponsor_key', bin2hex(random_bytes(32)));
        }
        return hash_hmac('sha256', $project['id'].':'.$project['token'], session_get('stapleport_sponsor_key'));
    }

    public function onStartup()
    {
        if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'index.php') {
            return;
        }
        if (isset($_GET['sp_tip'])) {
            $project = $this->sponsoredProject();
            $proof = $_POST['sponsor'] ?? null;
            if (!$project || !is_string($proof) || !hash_equals($this->proof($project), $proof)) {
                http_response_code(404);
                exit;
            }
        }
        Tips::route();
    }

    public function getPluginName() { return 'Stapleport'; }
    public function getPluginDescription() { return 'Accept fixed sponsorships on one public Kanboard project with Stapleport Collect.'; }
    public function getPluginAuthor() { return 'Stapleport'; }
    public function getPluginVersion() { return '1.0.1'; }
    public function getPluginHomepage() { return 'https://github.com/ZWJKFLC/kanboard-stapleport'; }
    public function getCompatibleVersion() { return '>=1.2.59'; }
}
