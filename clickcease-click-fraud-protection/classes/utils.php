<?php

if (!defined('ABSPATH')) {
    die();
}

const CC_REGEX_PORT = '/((?::))(?:[0-9]+)$/';
const CC_REGEX_HOSTNAME = '/^(?:https?:\/\/)?(?:www\.)?/i';

class Utils
{
  public static function getServerVariable($key)
  {
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- raw value: callers compare, sanitize or log it
    return isset($_SERVER[$key]) ? wp_unslash($_SERVER[$key]) : '';
  }

  public static function getCookieVariable($key)
  {
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- raw value: callers sanitize it
    return isset($_COOKIE[$key]) ? wp_unslash($_COOKIE[$key]) : '';
  }

  public static function get_the_user_ip()
  {
    $ip = "";
    if (!empty(Utils::getServerVariable('HTTP_CLIENT_IP'))) {
      //check ip from share internet
      $ip = Utils::getServerVariable('HTTP_CLIENT_IP');
    } elseif (!empty(Utils::getServerVariable('HTTP_X_FORWARDED_FOR'))) {
      //to check ip is pass from proxy
      $ip = Utils::getServerVariable('HTTP_X_FORWARDED_FOR');
    } else {
      $ip = Utils::getServerVariable('REMOTE_ADDR');
    }
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- existing public filter, sites may use it
    $ip_explode = explode(',', apply_filters('wpb_get_ip', $ip))[0];
    
    return preg_replace(CC_REGEX_PORT, '', $ip_explode);
  }

  private static function getResponseObject($statusCode, $message)
  {
    return [
      "status" => $statusCode,
      "message" => $message,
    ];
  }

  public static function getHttpResponse(int $statusCode, string $message)
  {
    $response = Utils::getResponseObject($statusCode, $message);
    return json_encode($response);
  }

  public static function getHttpErrorResponse(string $message)
  {
    return Utils::getHttpResponse(HTTPCode::BAD_REQUEST, $message);
  }

  public static function getHttpSuccessResponse($responseArray = [])
  {
    $response = Utils::getResponseObject(HTTPCode::SUCCESS, ResponseMessage::SUCCESS);
    return json_encode(array_merge($response, $responseArray));
  }

  public static function getDomain()
  {
    $pieces = wp_parse_url(home_url());
    $domain = isset($pieces['host']) ? $pieces['host'] : '';
    $res = preg_replace(CC_REGEX_HOSTNAME, "", $domain);
    return $res;
  }

  public static function get_host()
  {
    $domain = str_replace('http://', '', get_site_url());
    $domain = str_replace('https://', '', $domain);
    return $domain;
  }
}
