<?php

function validPsuPoint($point) {
    return is_array($point) && array_is_list($point) && count($point) === 2
        && is_numeric($point[0]) && is_numeric($point[1])
        && abs((float)$point[0]) <= 180 && abs((float)$point[1]) <= 90;
}

function countDistinctPsuPoints($points) {
    if (!is_array($points) || !array_is_list($points)) {
        return 0;
    }
    $unique = [];
    foreach ($points as $point) {
        if (!validPsuPoint($point)) {
            return 0;
        }
        $unique[json_encode([(float)$point[0] + 0.0, (float)$point[1] + 0.0])] = true;
    }
    return count($unique);
}

function psuValidPolygon($points) {
    if (countDistinctPsuPoints($points) < 3) {
        return false;
    }
    $area = 0.0;
    $previous = end($points);
    foreach ($points as $point) {
        $area += ($previous[0] - $points[0][0]) * ($point[1] - $points[0][1])
            - ($point[0] - $points[0][0]) * ($previous[1] - $points[0][1]);
        $previous = $point;
    }
    return $area != 0;
}

function psuPolylineType($coords) {
    if (!is_array($coords) || !array_is_list($coords) || !$coords) {
        return null;
    }
    $isMulti = is_array($coords[0][0] ?? null);
    foreach ($isMulti ? $coords : [$coords] as $segment) {
        if (countDistinctPsuPoints($segment) < 2) {
            return null;
        }
    }
    return $isMulti ? 'MultiLineString' : 'LineString';
}
