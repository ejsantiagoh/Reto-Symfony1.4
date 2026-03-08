<?php
class apiActions extends sfActions
{
  // TVMaze API - gratuita, sin key, compatible con TLS antiguo
  const API_BASE = 'http://api.tvmaze.com';

  public function executeIndex(sfWebRequest $request)
  {
    $query = $request->getParameter('query', '');
    $page  = $request->getParameter('page', 0);

    if ($query)
    {
      $url = self::API_BASE . '/search/shows?q=' . urlencode($query);
    }
    else
    {
      $url = self::API_BASE . '/shows?page=' . $page;
    }

    $raw = $this->fetchApi($url);

    // Normalizar: búsqueda devuelve {score, show}, listado devuelve show directo
    $this->shows = array();
    if (is_array($raw))
    {
      foreach ($raw as $item)
      {
        $this->shows[] = isset($item['show']) ? $item['show'] : $item;
      }
    }

    $this->query   = $query;
    $this->page    = (int)$page;
    $this->error   = empty($raw) ? 'No se pudo conectar con la API' : null;
    $this->isSearch = (bool)$query;
  }

  public function executeShow(sfWebRequest $request)
  {
    $id   = $request->getParameter('id');
    $show = $this->fetchApi(self::API_BASE . '/shows/' . $id . '?embed=cast');

    // Sin forward404Unless — mostrar error amigable en su lugar
    if (empty($show) || !isset($show['id']))
    {
      $this->show  = null;
      $this->cast  = array();
      $this->error = 'No se encontró la serie con ID: ' . $id;
      return;
    }

    $this->show  = $show;
    $this->error = null;
    $this->cast  = isset($show['_embedded']['cast'])
                  ? array_slice($show['_embedded']['cast'], 0, 6)
                  : array();
  }

  private function fetchApi($url)
  {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,            $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT,        15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERAGENT,      'Mozilla/5.0');
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $response = curl_exec($ch);
    curl_close($ch);

    if (!$response) return array();
    $data = json_decode($response, true);
    return $data ? $data : array();
  }
}